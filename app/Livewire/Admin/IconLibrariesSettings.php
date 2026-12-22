<?php

namespace App\Livewire\Admin;

use App\Services\IconLibraryService;
use App\Services\SvgSanitizerService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class IconLibrariesSettings extends Component
{
    use WithFileUploads;

    public $uploadFile = null;

    public string $libraryName = '';

    public string $libraryPrefix = '';

    public bool $showUploadModal = false;

    public function mount(): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.edit'), 403);
    }

    public function openUploadModal(): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.edit'), 403);

        $this->reset(['uploadFile', 'libraryName', 'libraryPrefix']);
        $this->showUploadModal = true;
    }

    public function closeUploadModal(): void
    {
        $this->showUploadModal = false;
    }

    public function uploadCustomLibrary(): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.edit'), 403);

        $this->validate([
            'uploadFile' => 'required|file|mimes:json|extensions:json|max:5120',
            'libraryName' => 'required|string|max:100',
            'libraryPrefix' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9\-]+$/'],
        ]);

        $prefix = Str::slug($this->libraryPrefix, '-');
        if (preg_match('/^[a-z0-9\-]+$/', $prefix) !== 1 || $prefix === 'lucide') {
            $this->addError('libraryPrefix', 'Invalid or reserved library prefix.');

            return;
        }

        $content = json_decode(File::get($this->uploadFile->getRealPath()), true);

        if (! is_array($content) || empty($content)) {
            $this->addError('uploadFile', 'Invalid icon pack JSON format. Must contain an array of icons.');

            return;
        }

        $rawIcons = $content['icons'] ?? $content;
        if (! is_array($rawIcons) || empty($rawIcons)) {
            $this->addError('uploadFile', 'Icon pack must contain at least one icon.');

            return;
        }

        $sanitizer = app(SvgSanitizerService::class);
        $sanitizedIcons = [];

        foreach ($rawIcons as $iconKey => $iconData) {
            $safeName = (string) preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $iconKey);
            if ($safeName === '') {
                $this->addError('uploadFile', 'Icon pack contains an invalid icon identifier.');

                return;
            }

            $rawSvg = is_array($iconData)
                ? ($iconData['svg'] ?? null)
                : (is_string($iconData) ? $iconData : null);

            if (! is_string($rawSvg) || trim($rawSvg) === '') {
                $this->addError('uploadFile', "Icon '{$safeName}' is missing SVG markup.");

                return;
            }

            $svgCandidate = stripos($rawSvg, '<svg') !== false
                ? $rawSvg
                : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.$rawSvg.'</svg>';

            try {
                $cleanedSvg = $sanitizer->clean($svgCandidate);
            } catch (\Throwable) {
                $cleanedSvg = null;
            }

            if ($cleanedSvg !== null) {
                $cleanedSvg = trim((string) preg_replace('/^\s*<\?xml[^>]*\?>\s*/i', '', $cleanedSvg));
            }

            // Reject unparseable, stripped-empty, or non-SVG output
            if (
                $cleanedSvg === null ||
                $cleanedSvg === '' ||
                stripos($cleanedSvg, '<svg') === false ||
                preg_match('/^<svg\b[^>]*>\s*<\/svg>$|^<svg\b[^>]*\/>$/is', $cleanedSvg) === 1
            ) {
                $this->addError('uploadFile', "Icon '{$safeName}' was rejected because it contains invalid or unsafe SVG markup.");

                return;
            }

            if (is_array($iconData)) {
                $tags = isset($iconData['tags']) && is_array($iconData['tags'])
                    ? array_values(array_filter(array_map(fn ($t) => is_scalar($t) ? trim((string) $t) : '', $iconData['tags'])))
                    : [];

                $sanitizedIcons[$safeName] = [
                    'label' => isset($iconData['label']) && is_scalar($iconData['label'])
                        ? trim((string) $iconData['label'])
                        : Str::title(str_replace(['-', '_'], ' ', $safeName)),
                    'tags' => $tags,
                    'svg' => $cleanedSvg,
                ];
            } else {
                $sanitizedIcons[$safeName] = $cleanedSvg;
            }
        }

        $manifestData = [
            'name' => $this->libraryName,
            'prefix' => $prefix,
            'is_active' => true,
            'is_system' => false,
            'icons' => $sanitizedIcons,
        ];

        $targetDir = storage_path('app/icons');
        if (! File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $realTargetDir = realpath($targetDir);
        if ($realTargetDir === false) {
            $this->addError('uploadFile', 'Failed to resolve icon library storage directory.');

            return;
        }

        $targetFile = $realTargetDir.DIRECTORY_SEPARATOR.$prefix.'.json';
        File::put($targetFile, json_encode($manifestData, JSON_PRETTY_PRINT));

        app(IconLibraryService::class)->clearCache();

        session()->flash('success', "Icon library '{$this->libraryName}' uploaded successfully!");
        $this->closeUploadModal();
    }

    public function deleteLibrary(string $prefix): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.edit'), 403);

        if (preg_match('/^[a-z0-9\-]+$/', $prefix) !== 1 || $prefix === 'lucide') {
            abort(422, 'Invalid icon library prefix.');
        }

        $iconsDir = storage_path('app/icons');
        $realIconsDir = realpath($iconsDir);
        if ($realIconsDir === false) {
            return;
        }

        $targetFile = $realIconsDir.DIRECTORY_SEPARATOR.$prefix.'.json';
        $realTargetFile = realpath($targetFile);

        if (
            $realTargetFile !== false &&
            is_file($realTargetFile) &&
            str_starts_with($realTargetFile, $realIconsDir.DIRECTORY_SEPARATOR)
        ) {
            File::delete($realTargetFile);
            app(IconLibraryService::class)->clearCache();
            session()->flash('success', 'Icon library deleted successfully.');
        }
    }

    public function toggleLibrary(string $prefix): void
    {
        abort_unless(auth()->user()?->hasPermission('settings.edit'), 403);

        if (preg_match('/^[a-z0-9\-]+$/', $prefix) !== 1 || $prefix === 'lucide') {
            abort(422, 'Invalid icon library prefix.');
        }

        $iconsDir = storage_path('app/icons');
        $realIconsDir = realpath($iconsDir);
        if ($realIconsDir === false) {
            return;
        }

        $targetFile = $realIconsDir.DIRECTORY_SEPARATOR.$prefix.'.json';
        $realTargetFile = realpath($targetFile);

        if (
            $realTargetFile !== false &&
            is_file($realTargetFile) &&
            str_starts_with($realTargetFile, $realIconsDir.DIRECTORY_SEPARATOR)
        ) {
            $content = json_decode(File::get($realTargetFile), true);
            if (is_array($content)) {
                $content['is_active'] = ! ($content['is_active'] ?? true);
                File::put($realTargetFile, json_encode($content, JSON_PRETTY_PRINT));
                app(IconLibraryService::class)->clearCache();
            }
        }
    }

    public function render()
    {
        $iconService = app(IconLibraryService::class);
        $libraries = $iconService->getLibraries();

        return view('livewire.admin.icon-libraries-settings', [
            'libraries' => $libraries,
        ]);
    }
}
