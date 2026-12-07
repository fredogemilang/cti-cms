<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\InteractsWithMediaModal;
use App\Models\Media;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class TiptapMediaPicker extends Component
{
    use InteractsWithMediaModal, WithFileUploads, WithPagination;

    // Modal state
    public bool $showModal = false;

    public string $activeTab = 'library';

    // Library state
    public string $search = '';

    public string $filterType = 'images';

    public ?int $selectedMediaId = null;

    public ?array $selectedMedia = null;

    public array $selectedMediaIds = [];

    // Upload state
    public $uploadFile = null;

    public array $uploadFiles = [];

    public bool $uploading = false;

    protected $listeners = [
        'openTiptapMediaPicker' => 'openModal',
        'open-media-picker' => 'openForField',
    ];

    /** Field name that requested the picker (for settings pages, etc.) */
    public ?string $requestingField = null;

    public bool $compact = false;

    public ?string $value = null;

    public string $label = 'Insert Image';

    public bool $showTrigger = false;

    public function openModal(?string $field = null): void
    {
        $this->showModal = true;
        $this->activeTab = 'library';
        $this->search = '';
        $this->resetPage();
        $this->selectedMediaId = null;
        $this->selectedMediaIds = [];
        $this->selectedMedia = null;
        $this->loadInspectorFromMediaId(null);
        $this->requestingField = $field;
    }

    public function openForField(?string $field = null): void
    {
        $this->openModal($field);
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset([
            'uploadFile',
            'uploadFiles',
            'uploading',
            'selectedMediaId',
            'selectedMediaIds',
            'selectedMedia',
            'selectedMediaDetails',
            'detailAltText',
            'detailTitle',
            'detailDescription',
            'detailsSaved',
        ]);
    }

    public function selectMedia(int $mediaId)
    {
        $this->selectedMediaIds = [$mediaId];
        $this->selectedMediaId = $mediaId;
        $this->loadInspectorFromMediaId($mediaId);
        $this->selectedMedia = $this->selectedMediaDetails;
    }

    public function confirmSelection()
    {
        if ($this->selectedMedia) {
            $imageUrl = $this->selectedMedia['webp_url'] ?? $this->selectedMedia['url'];
            $altText = $this->selectedMedia['alt_text'] ?? $this->selectedMedia['original_filename'];

            // Dispatch browser event for TipTap editor
            $this->dispatch('tiptap-media-selected',
                url: $imageUrl,
                alt: $altText
            );

            // Dispatch Livewire event for settings pages, page forms, etc.
            if ($this->requestingField) {
                $this->dispatch('media-selected',
                    mediaPath: $this->selectedMedia['path'],
                    field: $this->requestingField
                );
            }
        }
        $this->closeModal();
    }

    public function updatedUploadFiles(): void
    {
        if (! empty($this->uploadFiles)) {
            $this->uploadAndSelect();
        }
    }

    public function updatedUploadFile(): void
    {
        if ($this->uploadFile) {
            $this->uploadAndSelect();
        }
    }

    public function uploadAndSelect()
    {
        $filesToUpload = [];
        if (! empty($this->uploadFiles)) {
            $filesToUpload = is_array($this->uploadFiles) ? $this->uploadFiles : [$this->uploadFiles];
        } elseif ($this->uploadFile) {
            $filesToUpload = [$this->uploadFile];
        }

        $this->processImmediateUpload($filesToUpload, 'jpg,jpeg,png,gif,webp,svg', false);
    }

    public function clearUpload()
    {
        $this->reset(['uploadFile', 'uploadFiles', 'uploading']);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getMediaProperty()
    {
        $query = Media::query();

        // Only show images for TipTap
        $query->images();

        // Apply search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('original_filename', 'like', '%'.$this->search.'%')
                    ->orWhere('title', 'like', '%'.$this->search.'%')
                    ->orWhere('alt_text', 'like', '%'.$this->search.'%');
            });
        }

        return $query->orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate(24);
    }

    public function render()
    {
        return view('livewire.admin.media-picker', [
            'mediaItems' => $this->media,
            'isTiptap' => true,
        ]);
    }
}
