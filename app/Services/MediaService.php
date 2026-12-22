<?php

namespace App\Services;

use App\Jobs\GenerateImageVariants;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Upload a file and create media record.
     */
    public function upload(UploadedFile $file, ?array $metadata = []): Media
    {
        $allowedExtensions = array_map('strtolower', (array) config('media.allowed_extensions', []));
        $allowedMimes = array_map('strtolower', (array) config('media.allowed_mimes', []));

        $originalName = $file->getClientOriginalName();
        $extension = strtolower(trim((string) ($file->getClientOriginalExtension() ?: pathinfo($originalName, PATHINFO_EXTENSION))));

        if ($extension === '' || ! in_array($extension, $allowedExtensions, true)) {
            throw new \InvalidArgumentException("File extension '{$extension}' is not allowed.");
        }

        // Block dangerous executable/markup double extensions (e.g. shell.php.jpg, payload.html.png)
        if (preg_match('/\.(php\d*|phtml|phar|html?|xhtml|shtml|js|mjs|cgi|pl|py|sh|asp|aspx|jsp|htaccess|user\.ini)\./i', $originalName)) {
            throw new \InvalidArgumentException('Suspicious double extension detected in filename.');
        }

        $realPath = $file->getRealPath();
        if ($realPath === false || ! is_file($realPath)) {
            throw new \InvalidArgumentException('Uploaded file could not be read.');
        }

        $mimeType = strtolower(trim((string) $file->getMimeType()));
        $contents = file_get_contents($realPath);
        if ($contents === false) {
            throw new \RuntimeException('Failed to read uploaded file contents.');
        }

        // Sanitize SVG before it touches disk — covers admin UI, API, and MCP uploads
        if ($extension === 'svg' || $mimeType === 'image/svg+xml' || $mimeType === 'image/svg') {
            if ($extension !== 'svg' || ! in_array('image/svg+xml', $allowedMimes, true)) {
                throw new \InvalidArgumentException("MIME type '{$mimeType}' is not allowed for extension '{$extension}'.");
            }

            $contents = app(SvgSanitizerService::class)->clean($contents);
            if ($contents === null || stripos($contents, '<svg') === false) {
                throw new \RuntimeException('SVG rejected: could not be parsed or sanitized.');
            }

            $mimeType = 'image/svg+xml';
        } elseif (! in_array($mimeType, $allowedMimes, true)) {
            throw new \InvalidArgumentException("MIME type '{$mimeType}' is not allowed.");
        }

        // Generate unique filename after strict extension & MIME validation
        $filename = $this->generateUniqueFilename($file);
        $path = config('media.path').'/'.$filename;

        // Store the file
        $disk = Storage::disk(config('media.disk'));
        $disk->put($path, $contents);

        // Optimize original image if enabled
        if ($this->isImage($mimeType)) {
            $this->optimizeOriginal($path, $mimeType);
        }

        // Get updated size and dimensions after optimization
        $fullPath = $disk->path($path);
        $size = file_exists($fullPath) ? filesize($fullPath) : strlen($contents);
        $dimensions = $this->isImage($mimeType) ? $this->getImageDimensions($fullPath) : null;

        // Create media record
        $media = Media::create([
            'filename' => $filename,
            'original_filename' => $originalName,
            'mime_type' => $mimeType,
            'file_extension' => $extension,
            'size' => $size,
            'path' => $path,
            'width' => $dimensions['width'] ?? null,
            'height' => $dimensions['height'] ?? null,
            'alt_text' => ! empty($metadata['alt_text']) ? $metadata['alt_text'] : $originalName,
            'title' => $metadata['title'] ?? pathinfo($originalName, PATHINFO_FILENAME),
            'description' => $metadata['description'] ?? null,
            'uploaded_by' => $metadata['uploaded_by'] ?? auth()->id() ?? 1,
        ]);

        // Convert to WebP if it's an image and conversion is enabled
        if ($this->shouldConvertToWebp($mimeType)) {
            $webpPath = $this->convertToWebp($path);
            if ($webpPath) {
                $media->update(['webp_path' => $webpPath]);
            }
        }

        // Queue responsive variant generation for raster images.
        if ($this->isImage($mimeType) && $mimeType !== 'image/svg+xml') {
            GenerateImageVariants::dispatch($media->id);
        }

        return $media;
    }

    /**
     * Generate a unique filename for the uploaded file.
     */
    protected function generateUniqueFilename(UploadedFile $file): string
    {
        $allowedExtensions = array_map('strtolower', (array) config('media.allowed_extensions', []));
        $originalName = $file->getClientOriginalName();
        $extension = strtolower(trim((string) ($file->getClientOriginalExtension() ?: pathinfo($originalName, PATHINFO_EXTENSION))));

        if ($extension === '' || ! in_array($extension, $allowedExtensions, true)) {
            throw new \InvalidArgumentException("File extension '{$extension}' is not allowed.");
        }

        $basename = pathinfo($originalName, PATHINFO_FILENAME);

        // Sanitize filename (Str::slug strips all dots so double extensions cannot survive)
        $basename = Str::slug($basename) ?: 'media';

        // Add timestamp and random string to ensure uniqueness
        return $basename.'-'.time().'-'.Str::random(8).'.'.$extension;
    }

    /**
     * Convert an image to WebP format.
     *
     * @param  string  $path  Relative path to the image
     * @return string|null Path to WebP version or null on failure
     */
    public function convertToWebp(string $path): ?string
    {
        try {
            if (! function_exists('imagewebp')) {
                \Log::warning('imagewebp() is not available on this server.');

                return null;
            }

            $disk = Storage::disk(config('media.disk'));
            $fullPath = $disk->path($path);

            if (! file_exists($fullPath)) {
                return null;
            }

            // 1. If file is already .webp or SVG vector, return path as-is
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if ($ext === 'webp' || $ext === 'svg') {
                return $path;
            }

            // Determine image type and create image resource
            $imageInfo = @getimagesize($fullPath);
            $mimeType = $imageInfo['mime'] ?? @mime_content_type($fullPath);

            if ($mimeType === 'image/webp' || $mimeType === 'image/svg+xml') {
                return $path;
            }

            $image = match ($mimeType) {
                'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($fullPath),
                'image/png' => @imagecreatefrompng($fullPath),
                'image/gif' => @imagecreatefromgif($fullPath),
                default => null,
            };

            if (! $image) {
                return null;
            }

            // Preserve transparency for PNG and GIF by allocating a clean alpha canvas
            if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
                $w = imagesx($image);
                $h = imagesy($image);
                $canvas = imagecreatetruecolor($w, $h);
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
                imagefill($canvas, 0, 0, $transparent);
                imagecopy($canvas, $image, 0, 0, 0, 0, $w, $h);
                imagedestroy($image);
                $image = $canvas;
            }

            // 2. Generate normalized WebP filename without double extension
            $filenameWithoutExt = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '', pathinfo($path, PATHINFO_BASENAME));
            $webpFilename = $filenameWithoutExt.'.webp';

            $dir = pathinfo($path, PATHINFO_DIRNAME);
            $webpPath = ($dir === '.' ? '' : $dir.'/').$webpFilename;
            $webpFullPath = $disk->path($webpPath);

            // Convert to WebP
            $quality = config('media.webp.quality', 80);
            $success = imagewebp($image, $webpFullPath, $quality);

            // Free up memory
            imagedestroy($image);

            return $success ? $webpPath : null;
        } catch (\Exception $e) {
            \Log::error('WebP conversion failed: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Delete a media file and its WebP version.
     */
    public function delete(Media $media): bool
    {
        return $media->delete();
    }

    /**
     * Update media metadata.
     */
    public function updateMetadata(Media $media, array $data): Media
    {
        $media->update([
            'alt_text' => $data['alt_text'] ?? $media->alt_text,
            'title' => $data['title'] ?? $media->title,
            'description' => $data['description'] ?? $media->description,
        ]);

        return $media->fresh();
    }

    /**
     * Get image dimensions.
     *
     * @param  string  $path  Full path to the image
     */
    protected function getImageDimensions(string $path): ?array
    {
        try {
            $imageInfo = getimagesize($path);

            return [
                'width' => $imageInfo[0] ?? null,
                'height' => $imageInfo[1] ?? null,
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Check if the MIME type is an image.
     */
    protected function isImage(string $mimeType): bool
    {
        return str_starts_with($mimeType, 'image/');
    }

    /**
     * Check if the image should be converted to WebP.
     */
    protected function shouldConvertToWebp(string $mimeType): bool
    {
        if (! config('media.webp.enabled', true)) {
            return false;
        }

        $convertTypes = config('media.webp.convert_types', []);

        return in_array($mimeType, $convertTypes);
    }

    /**
     * Bulk delete media files.
     *
     * @return int Number of deleted files
     */
    public function bulkDelete(array $mediaIds): int
    {
        $media = Media::whereIn('id', $mediaIds)->get();
        $count = 0;

        foreach ($media as $item) {
            if ($this->delete($item)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Optimize original image file (quality compression & optional max dimension resizing).
     */
    public function optimizeOriginal(string $path, string $mimeType): bool
    {
        if (! (bool) setting('img_optimize_original', true)) {
            return false;
        }

        if (! in_array($mimeType, ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
            return false;
        }

        try {
            $disk = Storage::disk(config('media.disk'));
            $fullPath = $disk->path($path);

            if (! file_exists($fullPath)) {
                return false;
            }

            $source = match ($mimeType) {
                'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($fullPath),
                'image/png' => @imagecreatefrompng($fullPath),
                'image/gif' => @imagecreatefromgif($fullPath),
                default => @imagecreatefromwebp($fullPath),
            };

            if (! $source) {
                return false;
            }

            // Preserve transparency for PNG, GIF, WebP
            if (in_array($mimeType, ['image/png', 'image/gif', 'image/webp'])) {
                imagepalettetotruecolor($source);
                imagealphablending($source, false);
                imagesavealpha($source, true);
            }

            $srcW = imagesx($source);
            $srcH = imagesy($source);

            $maxDim = (int) setting('img_max_dimension', 2560);
            $needsResize = $maxDim > 0 && ($srcW > $maxDim || $srcH > $maxDim);

            if ($needsResize) {
                if ($srcW >= $srcH) {
                    $targetW = $maxDim;
                    $targetH = (int) round($srcH * ($maxDim / $srcW));
                } else {
                    $targetH = $maxDim;
                    $targetW = (int) round($srcW * ($maxDim / $srcH));
                }

                $canvas = imagecreatetruecolor($targetW, $targetH);
                if (in_array($mimeType, ['image/png', 'image/gif', 'image/webp'])) {
                    imagealphablending($canvas, false);
                    imagesavealpha($canvas, true);
                    $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
                    imagefilledrectangle($canvas, 0, 0, $targetW, $targetH, $transparent);
                }
                imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetW, $targetH, $srcW, $srcH);
                imagedestroy($source);
                $source = $canvas;
            }

            $jpgQ = (int) setting('img_jpg_quality', 85);
            $webpQ = (int) setting('img_webp_quality', 80);

            match ($mimeType) {
                'image/jpeg', 'image/jpg' => imagejpeg($source, $fullPath, $jpgQ),
                'image/webp' => function_exists('imagewebp') ? imagewebp($source, $fullPath, $webpQ) : imagepng($source, $fullPath, 6),
                'image/gif' => imagegif($source, $fullPath),
                default => imagepng($source, $fullPath, 6),
            };

            imagedestroy($source);
            clearstatcache(true, $fullPath);

            return true;
        } catch (\Exception $e) {
            \Log::error('Original image optimization failed: '.$e->getMessage());

            return false;
        }
    }
}
