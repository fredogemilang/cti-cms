<?php

namespace App\Services;

use App\Models\Page;
use App\Models\Theme;
use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use ZipArchive;

class ThemeManager
{
    /**
     * Maximum cumulative uncompressed archive size (100 MB).
     */
    protected const MAX_UNCOMPRESSED_ZIP_BYTES = 104857600;

    /**
     * Strictly allowed static asset extensions that may be copied into public/themes/{slug}/assets/.
     *
     * @var array<int, string>
     */
    protected const SAFE_PUBLIC_ASSET_EXTENSIONS = [
        'css', 'js', 'mjs', 'map',
        'png', 'jpg', 'jpeg', 'gif', 'webp', 'svg', 'ico',
        'woff', 'woff2', 'ttf', 'otf', 'eot',
        'json', 'webm', 'mp4', 'pdf', 'txt',
    ];

    /**
     * Allowed screenshot image extensions in theme root.
     *
     * @var array<int, string>
     */
    protected const SAFE_SCREENSHOT_EXTENSIONS = [
        'png', 'jpg', 'jpeg', 'webp',
    ];

    protected string $themePath;

    public function __construct()
    {
        $this->themePath = base_path('themes');

        if (! File::exists($this->themePath)) {
            File::makeDirectory($this->themePath, 0755, true);
        }
    }

    /**
     * Install a theme from a zip file.
     */
    public function install(string $zipPath): Theme
    {
        if (! class_exists('ZipArchive')) {
            throw new Exception('The PHP Zip extension is not enabled. Please enable it in your php.ini configuration.');
        }

        // Validate file size (100MB max)
        if (filesize($zipPath) > 100 * 1024 * 1024) {
            throw new Exception('Theme file is too large. Maximum size is 100MB.');
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            throw new Exception('Failed to open zip file.');
        }

        // Validate zip structure, cumulative uncompressed size, path traversal, and malicious code
        try {
            $this->validateThemeZip($zip);
        } catch (\Throwable $e) {
            $zip->close();
            throw $e;
        }

        // Extract to temporary location to read manifest
        $tempPath = storage_path('app/temp/themes/'.uniqid('', true));
        $extracted = $zip->extractTo($tempPath);
        $zip->close();

        if (! $extracted) {
            File::deleteDirectory($tempPath);
            throw new Exception('Failed to extract theme zip archive.');
        }

        // Find theme.json
        $files = File::allFiles($tempPath);
        $manifestFile = null;
        foreach ($files as $file) {
            if ($file->getFilename() === 'theme.json') {
                $manifestFile = $file;
                break;
            }
        }

        if (! $manifestFile) {
            File::deleteDirectory($tempPath);
            throw new Exception('theme.json not found in the zip file.');
        }

        $manifest = json_decode(file_get_contents($manifestFile->getPathname()), true);
        if (! is_array($manifest)) {
            File::deleteDirectory($tempPath);
            throw new Exception('Invalid theme.json manifest.');
        }

        // Validate manifest
        try {
            $this->validateManifest($manifest);
        } catch (\Throwable $e) {
            File::deleteDirectory($tempPath);
            throw $e;
        }

        $slug = (string) $manifest['slug'];
        $realThemeRoot = realpath($this->themePath);
        if ($realThemeRoot === false) {
            File::deleteDirectory($tempPath);
            throw new Exception('Themes root directory could not be resolved.');
        }

        $targetPath = $realThemeRoot.DIRECTORY_SEPARATOR.$slug;
        if (dirname($targetPath) !== $realThemeRoot || basename($targetPath) !== $slug) {
            File::deleteDirectory($tempPath);
            throw new Exception('Invalid theme target directory.');
        }

        if (File::exists($targetPath)) {
            File::deleteDirectory($tempPath);
            throw new Exception("Theme with slug '{$slug}' already exists.");
        }

        // Move from temp to target
        $sourceDir = $manifestFile->getPath();
        File::moveDirectory($sourceDir, $targetPath);
        File::deleteDirectory($tempPath);

        // Sanitize screenshot metadata before storing in DB
        $screenshot = null;
        if (! empty($manifest['screenshot']) && is_string($manifest['screenshot'])) {
            $cand = $manifest['screenshot'];
            $candExt = strtolower(pathinfo($cand, PATHINFO_EXTENSION));
            if (basename($cand) === $cand && in_array($candExt, self::SAFE_SCREENSHOT_EXTENSIONS, true)) {
                $screenshot = $cand;
            }
        }

        // Create DB record
        return Theme::create([
            'name' => $manifest['name'],
            'slug' => $slug,
            'version' => $manifest['version'] ?? '1.0.0',
            'description' => $manifest['description'] ?? null,
            'author' => $manifest['author'] ?? null,
            'author_url' => $manifest['author_url'] ?? null,
            'screenshot' => $screenshot,
            'supports' => $manifest['supports'] ?? [],
            'installed_at' => now(),
        ]);
    }

    /**
     * Validate theme ZIP file against Zip Slip, ZIP bombs, and dangerous code patterns.
     */
    protected function validateThemeZip(ZipArchive $zip): void
    {
        // Check for malicious code patterns
        $dangerousPatterns = [
            'eval(',
            'exec(',
            'shell_exec',
            'system(',
            'passthru(',
            'proc_open',
            'popen(',
            // '`', // Allow backticks for JS template literals
            'base64_decode(',
        ];

        $totalUncompressed = 0;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            if ($stat === false) {
                throw new Exception('Corrupted zip entry detected in theme archive.');
            }

            $filename = (string) ($stat['name'] ?? $zip->getNameIndex($i));
            $normalized = str_replace('\\', '/', $filename);

            if (
                str_contains($normalized, "\0") ||
                str_starts_with($normalized, '/') ||
                preg_match('#^[a-zA-Z]:/#', $normalized) ||
                str_contains($normalized, '../') ||
                str_ends_with($normalized, '/..') ||
                $normalized === '..'
            ) {
                throw new Exception("Unsafe path traversal entry detected in theme archive: {$filename}");
            }

            $entrySize = (int) ($stat['size'] ?? 0);
            if ($entrySize < 0) {
                throw new Exception('Invalid uncompressed entry size in theme archive.');
            }

            $totalUncompressed += $entrySize;
            if ($totalUncompressed > self::MAX_UNCOMPRESSED_ZIP_BYTES) {
                throw new Exception('Uncompressed theme archive exceeds maximum size of 100MB.');
            }

            // Only check PHP server-side execution files (.php, .phtml, .phar, .blade.php)
            if (! preg_match('/\.p(hp\d*|html|har)$/i', $filename)) {
                continue;
            }

            $content = (string) $zip->getFromIndex($i);
            foreach ($dangerousPatterns as $pattern) {
                if (stripos($content, $pattern) !== false) {
                    throw new Exception("Potentially dangerous code detected in {$filename}. Theme rejected for security reasons.");
                }
            }
        }
    }

    /**
     * Validate theme manifest.
     */
    protected function validateManifest(array $manifest): void
    {
        $required = ['name', 'slug', 'version'];

        foreach ($required as $field) {
            if (! isset($manifest[$field])) {
                throw new Exception("Missing required field in theme.json: {$field}");
            }
        }

        // Validate slug format (alphanumeric and dashes only)
        if (! preg_match('/^[a-z0-9-]+$/', $manifest['slug'])) {
            throw new Exception('Theme slug must contain only lowercase letters, numbers, and dashes.');
        }

        // Validate name length
        if (strlen($manifest['name']) < 1 || strlen($manifest['name']) > 100) {
            throw new Exception('Theme name must be between 1 and 100 characters.');
        }

        // Validate version format (simple semver check)
        if (! preg_match('/^\d+\.\d+\.\d+$/', $manifest['version'])) {
            throw new Exception('Theme version must follow semantic versioning (e.g., 1.0.0).');
        }
    }

    /**
     * Activate a theme.
     */
    public function activate(Theme|string $theme): void
    {
        if (is_string($theme)) {
            $theme = Theme::where('slug', $theme)->firstOrFail();
        }

        if ($theme->is_active) {
            return;
        }

        $manifestPath = $this->themePath.'/'.$theme->slug.'/theme.json';
        if (! File::exists($manifestPath)) {
            throw new Exception('Theme files not found.');
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);

        // Validate dependencies
        if (isset($manifest['requires'])) {
            $this->validateDependencies($manifest['requires'], $theme->name);
        }

        // Deactivate all other themes
        Theme::where('is_active', true)->update(['is_active' => false]);

        // Activate this theme
        $theme->update([
            'is_active' => true,
            'activated_at' => now(),
        ]);

        // Dynamically refresh active theme in singleton registry
        if (class_exists(ThemeLoader::class)) {
            app(ThemeLoader::class)->setActiveTheme($theme);
        }

        // Publish assets
        $this->publishAssets($theme);

        // Auto-create pages defined in theme.json seed_pages
        $this->seedPages($theme);

        // Clear caches
        $this->clearCaches();
    }

    public function publishAssets(Theme $theme): void
    {
        $slug = (string) $theme->slug;
        if (preg_match('/^[a-z0-9\-]+$/', $slug) !== 1) {
            throw new Exception("Invalid theme slug '{$slug}'.");
        }

        $themeDirReal = realpath($this->themePath.'/'.$slug);
        $themesRootReal = realpath($this->themePath);
        if (
            $themeDirReal === false ||
            $themesRootReal === false ||
            ! str_starts_with($themeDirReal.DIRECTORY_SEPARATOR, $themesRootReal.DIRECTORY_SEPARATOR)
        ) {
            return;
        }

        $sourcePath = $themeDirReal.DIRECTORY_SEPARATOR.'assets';
        $destPath = public_path('themes/'.$slug.'/assets');

        if (File::isDirectory($sourcePath) && ! is_link($sourcePath)) {
            $sourceReal = realpath($sourcePath);
            if ($sourceReal !== false && str_starts_with($sourceReal, $themeDirReal.DIRECTORY_SEPARATOR)) {
                if (! File::exists($destPath)) {
                    File::makeDirectory($destPath, 0755, true);
                }

                // Copy ONLY safe static asset extensions — never copy .php, .phtml, .phar, .htaccess, .user.ini into public/
                foreach (File::allFiles($sourceReal) as $file) {
                    if (is_link($file->getPathname())) {
                        continue;
                    }

                    $realFile = $file->getRealPath();
                    if ($realFile === false || ! str_starts_with($realFile, $sourceReal.DIRECTORY_SEPARATOR)) {
                        continue;
                    }

                    $basename = $file->getFilename();
                    if (str_starts_with($basename, '.')) {
                        continue;
                    }

                    if (preg_match('/\.(php\d*|phtml|phar|shtml|cgi|pl|py|sh|asp|aspx|jsp|htaccess|user\.ini)(\.|$)/i', $basename)) {
                        continue;
                    }

                    $ext = strtolower($file->getExtension());
                    if ($ext === '' || ! in_array($ext, self::SAFE_PUBLIC_ASSET_EXTENSIONS, true)) {
                        continue;
                    }

                    $relativePath = str_replace('\\', '/', $file->getRelativePathname());
                    if (str_contains($relativePath, '..') || str_starts_with($relativePath, '/')) {
                        continue;
                    }

                    $targetFile = $destPath.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
                    $targetDir = dirname($targetFile);
                    if (! File::exists($targetDir)) {
                        File::makeDirectory($targetDir, 0755, true);
                    }

                    File::copy($realFile, $targetFile);
                }

                File::deleteDirectory($sourceReal);
            }
        }

        // Handle screenshot safely (prevent path traversal / .env exfiltration & deletion)
        $manifestPath = $themeDirReal.DIRECTORY_SEPARATOR.'theme.json';

        if (File::isFile($manifestPath) && ! is_link($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $screenshotFile = is_array($manifest) ? ($manifest['screenshot'] ?? null) : null;

            if (is_string($screenshotFile) && $screenshotFile !== '') {
                $screenshotExt = strtolower(pathinfo($screenshotFile, PATHINFO_EXTENSION));

                if (
                    basename($screenshotFile) === $screenshotFile &&
                    ! str_contains($screenshotFile, '/') &&
                    ! str_contains($screenshotFile, '\\') &&
                    ! str_contains($screenshotFile, '..') &&
                    in_array($screenshotExt, self::SAFE_SCREENSHOT_EXTENSIONS, true)
                ) {
                    $sourceScreenshot = $themeDirReal.DIRECTORY_SEPARATOR.$screenshotFile;
                    $realSourceScreenshot = realpath($sourceScreenshot);

                    if (
                        $realSourceScreenshot !== false &&
                        is_file($realSourceScreenshot) &&
                        ! is_link($sourceScreenshot) &&
                        str_starts_with($realSourceScreenshot, $themeDirReal.DIRECTORY_SEPARATOR)
                    ) {
                        $destScreenshot = public_path('themes/'.$slug.'/'.$screenshotFile);

                        if (! File::exists(dirname($destScreenshot))) {
                            File::makeDirectory(dirname($destScreenshot), 0755, true);
                        }

                        if (File::copy($realSourceScreenshot, $destScreenshot)) {
                            File::delete($realSourceScreenshot);
                        }
                    }
                }
            }
        }
    }

    /**
     * Validate theme dependencies.
     */
    protected function validateDependencies(array $requires, string $themeName): void
    {
        // Check PHP version requirement
        if (isset($requires['php'])) {
            $requiredPhp = $requires['php'];
            $currentPhp = PHP_VERSION;

            if (! $this->versionSatisfies($currentPhp, $requiredPhp)) {
                throw new Exception(
                    "Theme '{$themeName}' requires PHP {$requiredPhp}, but current version is {$currentPhp}."
                );
            }
        }

        // Check CMS version requirement
        if (isset($requires['cms'])) {
            $requiredCms = $requires['cms'];
            $currentCms = config('cms.version', '1.0.0');

            if (! $this->versionSatisfies($currentCms, $requiredCms)) {
                throw new Exception(
                    "Theme '{$themeName}' requires CMS {$requiredCms}, but current version is {$currentCms}."
                );
            }
        }
    }

    /**
     * Check if a version satisfies a version constraint.
     */
    protected function versionSatisfies(string $current, string $constraint): bool
    {
        $current = ltrim($current, 'v');
        $constraint = trim($constraint);

        if (preg_match('/^(>=|>|<=|<|\^)?(.+)$/', $constraint, $matches)) {
            $operator = $matches[1] ?: '>=';
            $version = ltrim($matches[2], 'v');

            switch ($operator) {
                case '>=':
                    return version_compare($current, $version, '>=');
                case '>':
                    return version_compare($current, $version, '>');
                case '<=':
                    return version_compare($current, $version, '<=');
                case '<':
                    return version_compare($current, $version, '<');
                case '^':
                    $parts = explode('.', $version);
                    $major = (int) ($parts[0] ?? 0);
                    $nextMajor = ($major + 1).'.0.0';

                    return version_compare($current, $version, '>=')
                        && version_compare($current, $nextMajor, '<');
                default:
                    return version_compare($current, $version, '>=');
            }
        }

        return version_compare($current, $constraint, '>=');
    }

    /**
     * Delete a theme.
     */
    public function delete(Theme|string $theme): void
    {
        if (is_string($theme)) {
            $theme = Theme::where('slug', $theme)->firstOrFail();
        }

        // Prevent deleting active theme
        if ($theme->is_active) {
            throw new Exception('Cannot delete the active theme. Please activate a different theme first.');
        }

        $slug = (string) $theme->slug;
        if (preg_match('/^[a-z0-9\-]+$/', $slug) !== 1) {
            throw new Exception("Refusing to delete theme with invalid slug '{$slug}'.");
        }

        // Delete files safely within themes root
        $themesRootReal = realpath($this->themePath);
        $path = $this->themePath.'/'.$slug;
        if ($themesRootReal !== false && File::exists($path)) {
            $realTarget = realpath($path);
            if (
                $realTarget !== false &&
                $realTarget !== $themesRootReal &&
                str_starts_with($realTarget.DIRECTORY_SEPARATOR, $themesRootReal.DIRECTORY_SEPARATOR)
            ) {
                File::deleteDirectory($realTarget);
            }
        }

        // Delete public assets safely within public/themes
        $publicThemesRoot = public_path('themes');
        $publicAssetsPath = $publicThemesRoot.DIRECTORY_SEPARATOR.$slug;
        if (File::exists($publicThemesRoot) && File::exists($publicAssetsPath)) {
            $realPublicRoot = realpath($publicThemesRoot);
            $realPublicTarget = realpath($publicAssetsPath);
            if (
                $realPublicRoot !== false &&
                $realPublicTarget !== false &&
                $realPublicTarget !== $realPublicRoot &&
                str_starts_with($realPublicTarget.DIRECTORY_SEPARATOR, $realPublicRoot.DIRECTORY_SEPARATOR)
            ) {
                File::deleteDirectory($realPublicTarget);
            }
        }

        // Delete DB record
        $theme->delete();

        // Clear theme cache
        Cache::forget('theme.'.$slug);
    }

    /**
     * Get the currently active theme.
     */
    public function getActive(): ?Theme
    {
        return Cache::remember('theme.active', now()->addDay(), function () {
            return Theme::active()->first();
        });
    }

    /**
     * Discover themes from filesystem.
     */
    public function discover(): array
    {
        $discovered = [];
        $directories = File::directories($this->themePath);

        foreach ($directories as $directory) {
            $manifestPath = $directory.'/theme.json';
            if (File::exists($manifestPath)) {
                $manifest = json_decode(file_get_contents($manifestPath), true);
                if ($manifest && isset($manifest['slug'])) {
                    $discovered[] = [
                        'path' => $directory,
                        'manifest' => $manifest,
                    ];
                }
            }
        }

        return $discovered;
    }

    /**
     * Auto-create pages defined in theme.json seed_pages on activation.
     * Pages are marked as system pages (is_system = true) and cannot be deleted by admins.
     * Falls back to page_templates-based seeding if no seed_pages are defined.
     */
    protected function seedPages(Theme $theme): void
    {
        $seedPages = $theme->getSeedPages();
        $templateService = app(PageTemplateService::class);

        // If seed_pages is defined, use it
        if (! empty($seedPages)) {
            foreach ($seedPages as $pageDef) {
                $page = Page::withTrashed()->where('slug', $pageDef['slug'])->first();

                if ($page) {
                    // Restore if trashed, mark as system
                    if ($page->trashed()) {
                        $page->restore();
                    }
                    $page->update(['is_system' => true]);
                } else {
                    $page = Page::create([
                        'title' => $pageDef['title'],
                        'slug' => $pageDef['slug'],
                        'template' => $pageDef['template'] ?? 'default',
                        'status' => $pageDef['status'] ?? 'draft',
                        'menu_order' => $pageDef['menu_order'] ?? 0,
                        'author_id' => auth()->id() ?? 1,
                        'is_system' => true,
                    ]);
                }

                // Seed blocks from template schema if available
                $templateService->seedBlocks($page);
            }

            return;
        }

        // Fallback: seed from page_templates (legacy behavior)
        $pageTemplates = $theme->getPageTemplates();
        if (empty($pageTemplates)) {
            return;
        }

        foreach ($pageTemplates as $templateKey => $templateDef) {
            $page = Page::firstOrCreate(
                ['slug' => $templateKey],
                [
                    'title' => $templateDef['label'] ?? ucfirst($templateKey),
                    'status' => 'published',
                    'template' => $templateKey,
                    'author_id' => auth()->id() ?? 1,
                ]
            );
            $templateService->seedBlocks($page);
        }
    }

    /**
     * Clear all theme-related caches.
     */
    protected function clearCaches(): void
    {
        // Clear view cache
        Artisan::call('view:clear');

        // Clear route cache
        Artisan::call('route:clear');

        // Clear application cache
        Cache::flush();
    }
}
