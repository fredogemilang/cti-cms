<?php

namespace App\Livewire\Admin\Concerns;

use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

trait InteractsWithMediaModal
{
    public ?array $selectedMediaDetails = null;

    public string $detailAltText = '';

    public string $detailTitle = '';

    public string $detailDescription = '';

    public bool $detailsSaved = false;

    public function updatingFilterType(): void
    {
        $this->resetPage();
    }

    protected function serializeMediaRecord(Media $media): array
    {
        return [
            'id' => $media->id,
            'path' => $media->path,
            'webp_path' => $media->webp_path,
            'url' => $media->url,
            'webp_url' => $media->webp_url,
            'original_filename' => $media->original_filename,
            'title' => (string) ($media->title ?? ''),
            'alt_text' => (string) ($media->getRawOriginal('alt_text') ?? $media->alt_text ?? ''),
            'description' => (string) ($media->description ?? ''),
            'mime_type' => (string) ($media->mime_type ?? ''),
            'human_readable_size' => $media->human_readable_size,
            'width' => $media->width,
            'height' => $media->height,
            'is_image' => $media->isImage(),
            'uploaded_at' => $media->created_at?->format('M d, Y') ?? '',
            'uploader_name' => $media->uploader?->name ?? 'System',
        ];
    }

    protected function loadInspectorFromMediaId(?int $mediaId): void
    {
        $this->detailsSaved = false;

        if (! $mediaId) {
            $this->selectedMediaDetails = null;
            $this->detailAltText = '';
            $this->detailTitle = '';
            $this->detailDescription = '';

            return;
        }

        $media = Media::with('uploader')->find($mediaId);
        if (! $media) {
            $this->selectedMediaDetails = null;
            $this->detailAltText = '';
            $this->detailTitle = '';
            $this->detailDescription = '';

            return;
        }

        $serialized = $this->serializeMediaRecord($media);
        $this->selectedMediaDetails = $serialized;
        $this->detailAltText = $serialized['alt_text'];
        $this->detailTitle = $serialized['title'];
        $this->detailDescription = $serialized['description'];
    }

    public function saveSelectedDetails(): void
    {
        if (! $this->selectedMediaId) {
            return;
        }

        if (! auth()->user()?->can('media.edit')) {
            session()->flash('picker-error', 'You do not have permission to edit media details.');

            return;
        }

        $this->validate([
            'detailAltText' => 'nullable|string|max:255',
            'detailTitle' => 'nullable|string|max:255',
            'detailDescription' => 'nullable|string|max:1000',
        ]);

        $media = Media::with('uploader')->find($this->selectedMediaId);
        if (! $media) {
            return;
        }

        $updated = app(MediaService::class)->updateMetadata($media, [
            'alt_text' => $this->detailAltText,
            'title' => $this->detailTitle,
            'description' => $this->detailDescription,
        ])->load('uploader');

        $serialized = $this->serializeMediaRecord($updated);
        $this->selectedMediaDetails = $serialized;
        $this->selectedMedia = $serialized;
        $this->detailsSaved = true;

        $this->dispatch('media-updated');
    }

    public function deleteSelectedMedia(): void
    {
        if (! $this->selectedMediaId) {
            return;
        }

        if (! auth()->user()?->can('media.delete')) {
            session()->flash('picker-error', 'You do not have permission to delete media.');

            return;
        }

        $targetId = $this->selectedMediaId;
        $media = Media::find($targetId);
        if (! $media) {
            return;
        }

        $media->delete();

        if (property_exists($this, 'selectedMediaIds') && is_array($this->selectedMediaIds)) {
            $this->selectedMediaIds = array_values(array_filter(
                $this->selectedMediaIds,
                fn ($id) => (int) $id !== (int) $targetId
            ));
        }

        $nextId = (property_exists($this, 'selectedMediaIds') && ! empty($this->selectedMediaIds))
            ? (int) end($this->selectedMediaIds)
            : null;

        $this->selectedMediaId = $nextId;
        if ($nextId) {
            $this->loadInspectorFromMediaId($nextId);
            $this->selectedMedia = $this->selectedMediaDetails;
        } else {
            $this->selectedMedia = null;
            $this->loadInspectorFromMediaId(null);
        }

        $this->dispatch('media-deleted');
        session()->flash('picker-success', 'Media deleted permanently.');
    }

    protected function processImmediateUpload(array $filesToUpload, string $allowedMimes, bool $isMultiple = false): void
    {
        if (empty($filesToUpload)) {
            session()->flash('picker-error', 'Please select at least one file to upload.');

            return;
        }

        if (! auth()->user()?->can('media.upload')) {
            session()->flash('picker-error', 'You do not have permission to upload media.');

            return;
        }

        $maxKb = (int) config('media.max_file_size', 10240);
        $configuredExtensions = array_map('strtolower', (array) config('media.allowed_extensions', []));
        $requestedExtensions = array_filter(array_map(fn ($ext) => strtolower(trim($ext)), explode(',', $allowedMimes)));
        $effectiveExtensions = ! empty($configuredExtensions)
            ? array_values(array_intersect($requestedExtensions, $configuredExtensions))
            : $requestedExtensions;
        $allowedList = implode(',', $effectiveExtensions ?: $configuredExtensions);

        $this->uploading = true;

        try {
            $mediaService = app(MediaService::class);
            $uploadedMediaIds = [];
            $lastMedia = null;

            foreach ($filesToUpload as $file) {
                $validator = Validator::make(
                    ['file' => $file],
                    ['file' => "required|file|max:{$maxKb}|mimes:{$allowedList}|extensions:{$allowedList}"]
                );
                if ($validator->fails()) {
                    $this->addError('uploadFiles.*', $validator->errors()->first('file'));
                    $this->uploading = false;

                    return;
                }
            }

            foreach ($filesToUpload as $file) {
                $media = $mediaService->upload($file);
                $uploadedMediaIds[] = $media->id;
                $lastMedia = $media;
            }

            if ($isMultiple && property_exists($this, 'selectedMediaIds')) {
                $this->selectedMediaIds = array_values(array_unique(array_merge($this->selectedMediaIds, $uploadedMediaIds)));
            } elseif ($lastMedia) {
                if (property_exists($this, 'selectedMediaIds')) {
                    $this->selectedMediaIds = [$lastMedia->id];
                }
            }

            if ($lastMedia) {
                $this->selectedMediaId = $lastMedia->id;
                $this->loadInspectorFromMediaId($lastMedia->id);
                $this->selectedMedia = $this->selectedMediaDetails;
            }

            $this->activeTab = 'library';
            $this->resetPage();
            $this->reset(['uploadFile', 'uploadFiles', 'uploading']);

            session()->flash('picker-success', count($filesToUpload).' file(s) uploaded and selected.');
        } catch (ValidationException $e) {
            $this->uploading = false;
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Media picker upload error: '.$e->getMessage());
            session()->flash('picker-error', 'Upload failed: '.$e->getMessage());
            $this->uploading = false;
        }
    }
}
