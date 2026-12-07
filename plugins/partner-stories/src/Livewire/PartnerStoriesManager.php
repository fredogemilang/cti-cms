<?php

namespace Plugins\PartnerStories\Livewire;

use App\Models\Media;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;
use Plugins\PartnerStories\Support\PartnerStoriesStore;

class PartnerStoriesManager extends Component
{
    /** @var array<int, array<string, mixed>> */
    public array $stories = [];

    public bool $showEditor = false;

    public bool $showMediaPicker = false;

    public ?string $editingId = null;

    public string $youtubeUrl = '';

    public ?string $youtubeId = null;

    public string $originalYoutubeId = '';

    public ?int $imageMediaId = null;

    public ?string $imagePath = null;

    public ?string $previewImageUrl = null;

    public bool $manualImageSelected = false;

    public string $partnerNameEn = '';

    public string $partnerNameId = '';

    public string $summaryEn = '';

    public string $summaryId = '';

    public string $linkTextEn = 'Read More';

    public string $linkTextId = 'Selengkapnya';

    public string $accentColor = '#ED7F22';

    public bool $isActive = true;

    public ?string $fetchedOembedTitle = null;

    public function mount(): void
    {
        $this->reloadStories();
    }

    public function reloadStories(): void
    {
        $this->stories = PartnerStoriesStore::allStories();
    }

    public function startCreate(): void
    {
        $this->authorizeEdit();

        $this->resetEditorForm();
        $this->showEditor = true;
    }

    public function startEdit(string $id): void
    {
        $this->authorizeEdit();

        $found = collect($this->stories)->firstWhere('id', $id);
        if (! is_array($found)) {
            return;
        }

        $this->editingId = (string) $found['id'];
        $this->youtubeUrl = (string) ($found['youtube_url'] ?? '');
        $this->youtubeId = $found['youtube_id'] ?? null;
        $this->originalYoutubeId = (string) ($this->youtubeId ?? '');
        $this->imageMediaId = ! empty($found['image_media_id']) ? (int) $found['image_media_id'] : null;
        $this->imagePath = $found['image_path'] ?? null;
        $resolved = PartnerStoriesStore::resolveStoryImage($found);
        $this->previewImageUrl = $resolved !== '' ? resolve_block_asset($resolved) : null;
        $this->manualImageSelected = false;
        $this->partnerNameEn = (string) ($found['partner_name_en'] ?? '');
        $this->partnerNameId = (string) ($found['partner_name_id'] ?? '');
        $this->summaryEn = (string) ($found['summary_en'] ?? '');
        $this->summaryId = (string) ($found['summary_id'] ?? '');
        $this->linkTextEn = (string) ($found['link_text_en'] ?? 'Read More');
        $this->linkTextId = (string) ($found['link_text_id'] ?? 'Selengkapnya');
        $this->accentColor = (string) ($found['accent_color'] ?? '#ED7F22');
        $this->isActive = (bool) ($found['is_active'] ?? true);
        $this->fetchedOembedTitle = null;
        $this->resetErrorBag();
        $this->showEditor = true;
    }

    public function cancelEdit(): void
    {
        $this->showEditor = false;
        $this->resetEditorForm();
    }

    public function pullYoutubeThumbnail(): void
    {
        $this->authorizeEdit();
        $this->resetErrorBag('youtubeUrl');

        $ytId = PartnerStoriesStore::extractYoutubeId($this->youtubeUrl);
        if (! $ytId) {
            $this->addError('youtubeUrl', 'Enter a valid YouTube link (e.g. https://youtu.be/VIDEO_ID or https://www.youtube.com/watch?v=VIDEO_ID).');

            return;
        }

        $meta = PartnerStoriesStore::fetchYoutubeMetadata($this->youtubeUrl, $this->partnerNameEn ?: null);
        if (empty($meta['image_path'])) {
            $this->addError('youtubeUrl', "Could not download thumbnail from YouTube for video ID {$ytId}. Verify the video is public or pick a cover from Media Library.");

            return;
        }

        $this->youtubeId = $ytId;
        $this->imageMediaId = $meta['media_id'];
        $this->imagePath = $meta['image_path'];
        $this->previewImageUrl = resolve_block_asset($meta['image_path']);
        $this->manualImageSelected = false;
        $this->fetchedOembedTitle = $meta['oembed_title'];

        if (trim($this->partnerNameEn) === '' && ! empty($meta['oembed_title'])) {
            $this->partnerNameEn = $meta['oembed_title'];
        }
        if (trim($this->partnerNameId) === '' && ! empty($meta['oembed_title'])) {
            $this->partnerNameId = $meta['oembed_title'];
        }

        $this->dispatch('toast', type: 'success', message: "Pulled YouTube thumbnail ({$ytId}) into Media Library.");
    }

    public function openCoverMediaPicker(): void
    {
        $this->authorizeEdit();
        $this->showMediaPicker = true;
        $this->dispatch('open-media-picker', field: 'partner_story_cover');
    }

    #[On('media-selected')]
    public function onMediaSelected(string $field, int $mediaId, string $mediaPath, string $mediaUrl): void
    {
        if ($field !== 'partner_story_cover') {
            return;
        }

        $this->imageMediaId = $mediaId;
        $this->imagePath = $mediaPath;
        $this->previewImageUrl = $mediaUrl;
        $this->manualImageSelected = true;
        $this->showMediaPicker = false;
    }

    #[On('media-picker-closed')]
    public function onMediaPickerClosed(): void
    {
        $this->showMediaPicker = false;
    }

    public function saveStory(): void
    {
        $this->authorizeEdit();

        $this->validate([
            'youtubeUrl' => 'required|string|max:500',
            'partnerNameEn' => 'required|string|max:180',
            'partnerNameId' => 'nullable|string|max:180',
            'summaryEn' => 'required|string|max:1000',
            'summaryId' => 'nullable|string|max:1000',
            'linkTextEn' => 'required|string|max:60',
            'linkTextId' => 'required|string|max:60',
            'accentColor' => 'required|string|max:20',
            'isActive' => 'boolean',
        ]);

        $ytId = PartnerStoriesStore::extractYoutubeId($this->youtubeUrl);
        if (! $ytId) {
            $this->addError('youtubeUrl', 'Enter a valid YouTube link (youtu.be or youtube.com).');

            return;
        }

        $needsThumbnailPull = empty($this->imagePath)
            || (! $this->manualImageSelected && $ytId !== $this->originalYoutubeId);

        if ($needsThumbnailPull) {
            $media = PartnerStoriesStore::importThumbnailFromYoutube($ytId, $this->partnerNameEn);
            if ($media) {
                $this->imageMediaId = $media->id;
                $this->imagePath = PartnerStoriesStore::preferredMediaPath($media);
            }
        }

        $payload = [
            'id' => $this->editingId ?: (string) Str::slug($this->partnerNameEn, '-').'-'.Str::lower(Str::random(5)),
            'youtube_url' => trim($this->youtubeUrl),
            'youtube_id' => $ytId,
            'image_media_id' => $this->imageMediaId,
            'image_path' => $this->imagePath,
            'partner_name_en' => trim($this->partnerNameEn),
            'partner_name_id' => trim($this->partnerNameId) !== '' ? trim($this->partnerNameId) : trim($this->partnerNameEn),
            'summary_en' => trim($this->summaryEn),
            'summary_id' => trim($this->summaryId) !== '' ? trim($this->summaryId) : trim($this->summaryEn),
            'link_text_en' => trim($this->linkTextEn) ?: 'Read More',
            'link_text_id' => trim($this->linkTextId) ?: 'Selengkapnya',
            'accent_color' => trim($this->accentColor) ?: '#ED7F22',
            'is_active' => $this->isActive,
        ];

        $items = $this->stories;
        if ($this->editingId) {
            $updated = false;
            foreach ($items as $i => $row) {
                if (($row['id'] ?? '') === $this->editingId) {
                    $items[$i] = $payload;
                    $updated = true;
                    break;
                }
            }
            if (! $updated) {
                $items[] = $payload;
            }
        } else {
            $items[] = $payload;
        }

        $this->stories = PartnerStoriesStore::saveStories($items);
        $this->showEditor = false;
        $this->resetEditorForm();

        $this->dispatch('toast', type: 'success', message: 'Partner story saved and page cache cleared.');
    }

    public function refreshStoryThumbnail(string $id): void
    {
        $this->authorizeEdit();

        $items = $this->stories;
        foreach ($items as $i => $row) {
            if (($row['id'] ?? '') !== $id) {
                continue;
            }
            $ytId = PartnerStoriesStore::extractYoutubeId((string) ($row['youtube_url'] ?? ''));
            if (! $ytId) {
                $this->dispatch('toast', type: 'error', message: 'Invalid YouTube URL on this story.');

                return;
            }

            $media = PartnerStoriesStore::importThumbnailFromYoutube($ytId, (string) ($row['partner_name_en'] ?? ''));
            if (! $media) {
                $this->dispatch('toast', type: 'error', message: "Failed to download YouTube thumbnail ({$ytId}).");

                return;
            }

            $items[$i]['youtube_id'] = $ytId;
            $items[$i]['image_media_id'] = $media->id;
            $items[$i]['image_path'] = PartnerStoriesStore::preferredMediaPath($media);
            $this->stories = PartnerStoriesStore::saveStories($items);
            $this->dispatch('toast', type: 'success', message: 'Refreshed thumbnail from YouTube.');

            return;
        }
    }

    public function toggleActive(string $id): void
    {
        $this->authorizeEdit();

        $items = $this->stories;
        foreach ($items as $i => $row) {
            if (($row['id'] ?? '') === $id) {
                $items[$i]['is_active'] = ! (bool) ($row['is_active'] ?? true);
                break;
            }
        }

        $this->stories = PartnerStoriesStore::saveStories($items);
    }

    public function moveUp(string $id): void
    {
        $this->authorizeEdit();
        $this->swapByOffset($id, -1);
    }

    public function moveDown(string $id): void
    {
        $this->authorizeEdit();
        $this->swapByOffset($id, 1);
    }

    public function deleteStory(string $id): void
    {
        $this->authorizeEdit();

        $items = array_values(array_filter($this->stories, fn (array $row) => ($row['id'] ?? '') !== $id));
        $this->stories = PartnerStoriesStore::saveStories($items);

        if ($this->editingId === $id) {
            $this->cancelEdit();
        }

        $this->dispatch('toast', type: 'success', message: 'Partner story removed.');
    }

    protected function swapByOffset(string $id, int $offset): void
    {
        $items = $this->stories;
        $index = null;
        foreach ($items as $i => $row) {
            if (($row['id'] ?? '') === $id) {
                $index = $i;
                break;
            }
        }

        $target = $index !== null ? $index + $offset : null;
        if ($index === null || $target < 0 || $target >= count($items)) {
            return;
        }

        [$items[$index], $items[$target]] = [$items[$target], $items[$index]];
        $this->stories = PartnerStoriesStore::saveStories($items);
    }

    protected function resetEditorForm(): void
    {
        $this->editingId = null;
        $this->youtubeUrl = '';
        $this->youtubeId = null;
        $this->originalYoutubeId = '';
        $this->imageMediaId = null;
        $this->imagePath = null;
        $this->previewImageUrl = null;
        $this->manualImageSelected = false;
        $this->partnerNameEn = '';
        $this->partnerNameId = '';
        $this->summaryEn = '';
        $this->summaryId = '';
        $this->linkTextEn = 'Read More';
        $this->linkTextId = 'Selengkapnya';
        $this->accentColor = '#ED7F22';
        $this->isActive = true;
        $this->fetchedOembedTitle = null;
        $this->resetErrorBag();
    }

    protected function authorizeEdit(): void
    {
        $user = auth()->user();
        if (! $user || (! $user->isSuperAdmin() && ! $user->hasPermission('partner-stories.edit'))) {
            abort(403, 'Unauthorized.');
        }
    }

    public function render()
    {
        return view('partner-stories::livewire.partner-stories-manager');
    }
}
