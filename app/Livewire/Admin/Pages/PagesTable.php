<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Page;
use App\Services\EditorialWorkflowService;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class PagesTable extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

    public int $perPage = 20;

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    public array $selectedPages = [];

    public bool $selectAll = false;

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $pageToDelete = null;

    public bool $showBulkDeleteModal = false;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatus()
    {
        $this->resetPage();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedPages = $this->getPageIds();
        } else {
            $this->selectedPages = [];
        }
    }

    public function clearSelection()
    {
        $this->selectedPages = [];
        $this->selectAll = false;
    }

    protected function getPageIds(): array
    {
        return $this->buildQuery()->pluck('id')->map(fn ($id) => (string) $id)->toArray();
    }

    public function sortBy(string $field)
    {
        if (! in_array($field, ['title', 'slug', 'status', 'created_at', 'updated_at', 'published_at', 'menu_order'], true)) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function setStatus(string $status)
    {
        $this->status = $status;
        $this->resetPage();
    }

    protected function buildQuery()
    {
        if ($this->status === 'trash') {
            $query = Page::onlyTrashed()->with(['author', 'updatedBy']);
        } else {
            $query = Page::with(['author', 'updatedBy']);

            if ($this->status) {
                $query->where('status', $this->status);
            }
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('slug', 'like', '%'.$this->search.'%');
            });
        }

        $sortField = in_array($this->sortField, ['title', 'slug', 'status', 'created_at', 'updated_at', 'published_at', 'menu_order'], true)
            ? $this->sortField
            : 'created_at';
        $sortDirection = strtolower($this->sortDirection) === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($sortField, $sortDirection);
    }

    // === DELETE OPERATIONS ===

    public function confirmDelete(int $id)
    {
        abort_unless(auth()->user()?->hasPermission('pages.delete'), 403);

        $page = Page::find($id);
        if ($page && $page->isSystem()) {
            $this->dispatch('notify', type: 'error', message: 'System pages cannot be deleted.');

            return;
        }

        $this->pageToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->pageToDelete = null;
    }

    public function delete()
    {
        abort_unless(auth()->user()?->hasPermission('pages.delete'), 403);

        if ($this->pageToDelete) {
            $page = Page::find($this->pageToDelete);
            if ($page) {
                if ($page->isSystem()) {
                    $this->dispatch('notify', type: 'error', message: 'System pages cannot be deleted.');
                    $this->cancelDelete();

                    return;
                }
                $page->delete();
                $this->dispatch('notify', type: 'success', message: 'Page moved to trash!');
            }
        }

        $this->cancelDelete();
    }

    public function confirmBulkDelete()
    {
        abort_unless(auth()->user()?->hasPermission('pages.delete'), 403);

        if (count($this->selectedPages) > 0) {
            $this->showBulkDeleteModal = true;
        }
    }

    public function cancelBulkDelete()
    {
        $this->showBulkDeleteModal = false;
    }

    public function bulkDelete()
    {
        abort_unless(auth()->user()?->hasPermission('pages.delete'), 403);

        // Filter out system pages
        $deletableIds = Page::whereIn('id', $this->selectedPages)
            ->where(function ($q) {
                $q->where('is_system', false)->orWhereNull('is_system');
            })
            ->pluck('id');

        Page::whereIn('id', $deletableIds)->delete();
        $this->selectedPages = [];
        $this->selectAll = false;
        $this->showBulkDeleteModal = false;
        $this->dispatch('notify', type: 'success', message: 'Selected pages moved to trash! (System pages were skipped.)');
    }

    // === TRASH OPERATIONS ===

    public function restore(int $id)
    {
        abort_unless(auth()->user()?->hasAnyPermission(['pages.delete', 'content.trash.manage']), 403);

        $page = Page::onlyTrashed()->find($id);
        if ($page) {
            $page->restore();
            $this->dispatch('notify', type: 'success', message: 'Page restored!');
        }
    }

    public function forceDelete(int $id)
    {
        abort_unless(auth()->user()?->hasAnyPermission(['pages.delete', 'content.trash.manage']), 403);

        $page = Page::onlyTrashed()->find($id);
        if ($page && ! $page->isSystem()) {
            $page->blocks()->delete();
            $page->forceDelete();
            $this->dispatch('notify', type: 'success', message: 'Page permanently deleted!');
        }
    }

    public function emptyTrash()
    {
        abort_unless(auth()->user()?->hasAnyPermission(['pages.delete', 'content.trash.manage']), 403);

        $trashedPages = Page::onlyTrashed()->get();
        foreach ($trashedPages as $page) {
            if ($page->isSystem()) {
                continue;
            }
            $page->blocks()->delete();
            $page->forceDelete();
        }

        $this->dispatch('notify', type: 'success', message: 'Trash emptied!');
    }

    public function bulkRestore()
    {
        abort_unless(auth()->user()?->hasAnyPermission(['pages.delete', 'content.trash.manage']), 403);

        Page::onlyTrashed()->whereIn('id', $this->selectedPages)->restore();
        $this->selectedPages = [];
        $this->selectAll = false;
        $this->dispatch('notify', type: 'success', message: 'Selected pages restored!');
    }

    public function bulkForceDelete()
    {
        abort_unless(auth()->user()?->hasAnyPermission(['pages.delete', 'content.trash.manage']), 403);

        $pages = Page::onlyTrashed()->whereIn('id', $this->selectedPages)->get();
        foreach ($pages as $page) {
            if ($page->isSystem()) {
                continue;
            }
            $page->blocks()->delete();
            $page->forceDelete();
        }

        $this->selectedPages = [];
        $this->selectAll = false;
        $this->showBulkDeleteModal = false;
        $this->dispatch('notify', type: 'success', message: 'Selected pages permanently deleted!');
    }

    // === BULK ACTIONS ===

    public function bulkPublish()
    {
        abort_unless(auth()->user()?->hasAnyPermission(['pages.edit', 'pages.publish']), 403);
        abort_unless(app(EditorialWorkflowService::class)->canApprove(), 403);

        if (count($this->selectedPages) > 0) {
            Page::whereIn('id', $this->selectedPages)->update([
                'status' => 'published',
                'published_at' => now(),
            ]);
            $this->selectedPages = [];
            $this->selectAll = false;
            $this->dispatch('notify', type: 'success', message: 'Selected pages published!');
        }
    }

    public function bulkDraft()
    {
        abort_unless(auth()->user()?->hasPermission('pages.edit'), 403);

        if (count($this->selectedPages) > 0) {
            Page::whereIn('id', $this->selectedPages)->update(['status' => 'draft']);
            $this->selectedPages = [];
            $this->selectAll = false;
            $this->dispatch('notify', type: 'success', message: 'Selected pages set to draft!');
        }
    }

    // === QUICK ACTIONS ===

    public function quickPublish(int $id)
    {
        abort_unless(auth()->user()?->hasAnyPermission(['pages.edit', 'pages.publish']), 403);
        abort_unless(app(EditorialWorkflowService::class)->canApprove(), 403);

        $page = Page::find($id);
        if ($page) {
            $page->update([
                'status' => 'published',
                'published_at' => $page->published_at ?? now(),
            ]);
            $this->dispatch('notify', type: 'success', message: 'Page published!');
        }
    }

    public function quickDraft(int $id)
    {
        abort_unless(auth()->user()?->hasPermission('pages.edit'), 403);

        $page = Page::find($id);
        if ($page) {
            $page->update(['status' => 'draft']);
            $this->dispatch('notify', type: 'success', message: 'Page set to draft!');
        }
    }

    public function duplicate(int $id)
    {
        abort_unless(auth()->user()?->hasPermission('pages.create'), 403);

        $page = Page::with('allBlocks')->find($id);
        if ($page) {
            // Create duplicate page (always as non-system, user-created)
            $newPage = $page->replicate();
            $newPage->title = $page->title.' (Copy)';
            $newPage->slug = $page->slug.'-copy';
            $newPage->status = 'draft';
            $newPage->published_at = null;
            $newPage->is_system = false;
            $newPage->save();

            // Duplicate blocks
            foreach ($page->blocks as $block) {
                $newBlock = $block->replicate();
                $newBlock->page_id = $newPage->id;
                $newBlock->save();

                // Duplicate child blocks for repeaters
                foreach ($block->childBlocks as $childBlock) {
                    $newChildBlock = $childBlock->replicate();
                    $newChildBlock->page_id = $newPage->id;
                    $newChildBlock->parent_block_id = $newBlock->id;
                    $newChildBlock->save();
                }
            }

            $this->dispatch('notify', type: 'success', message: 'Page duplicated!');
        }
    }

    public bool $showQuickEditModal = false;

    #[Locked]
    public ?int $quickEditId = null;

    public string $quickEditTitle = '';

    public string $quickEditSlug = '';

    public string $quickEditStatus = 'draft';

    public function openQuickEdit(int $id)
    {
        abort_unless(auth()->user()?->hasPermission('pages.edit'), 403);

        $page = Page::findOrFail($id);
        $this->quickEditId = $page->id;
        $this->quickEditTitle = $page->title;
        $this->quickEditSlug = $page->slug;
        $this->quickEditStatus = $page->status;
        $this->showQuickEditModal = true;
    }

    public function saveQuickEdit()
    {
        abort_unless(auth()->user()?->hasPermission('pages.edit'), 403);

        if (! $this->quickEditId) {
            return;
        }

        $page = Page::findOrFail($this->quickEditId);
        $this->validate([
            'quickEditTitle' => 'required|string|max:255',
            'quickEditSlug' => 'required|string|max:255|unique:pages,slug,'.$page->id,
            'quickEditStatus' => 'required|in:draft,pending,pending_review,published,scheduled,private',
        ]);

        if (in_array($this->quickEditStatus, ['published', 'scheduled'], true)) {
            abort_unless(app(EditorialWorkflowService::class)->canApprove(), 403);
        }

        $page->update([
            'title' => $this->quickEditTitle,
            'slug' => $page->isSystem() ? $page->slug : $this->quickEditSlug,
            'status' => $this->quickEditStatus,
            'updated_by' => auth()->id(),
        ]);

        $this->showQuickEditModal = false;
        $this->dispatch('notify', type: 'success', message: 'Page updated via Quick Edit!');
    }

    public function render()
    {
        $pages = $this->buildQuery()->paginate($this->perPage);

        $statusCounts = [
            'all' => Page::count(),
            'published' => Page::where('status', 'published')->count(),
            'pending_review' => Page::where('status', 'pending_review')->count(),
            'draft' => Page::where('status', 'draft')->count(),
            'scheduled' => Page::where('status', 'scheduled')->count(),
            'private' => Page::where('status', 'private')->count(),
            'trash' => Page::onlyTrashed()->count(),
        ];

        return view('livewire.admin.pages.pages-table', compact('pages', 'statusCounts'));
    }
}
