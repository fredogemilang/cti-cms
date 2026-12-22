<?php

namespace App\Livewire\Admin\Cpt;

use App\Models\CustomPostType;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * @property-read array<string, int> $statusCounts
 */
class CptTable extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

    public int $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function sortBy(string $field)
    {
        if (! in_array($field, ['name', 'singular_label', 'plural_label', 'slug', 'is_active', 'created_at'], true)) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function toggleStatus(int $id)
    {
        abort_unless(auth()->user()?->hasPermission('cpt.edit'), 403);

        $cpt = CustomPostType::findOrFail($id);
        $cpt->update(['is_active' => ! $cpt->is_active]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $cpt->is_active ? 'Post type activated.' : 'Post type deactivated.',
        ]);
    }

    #[Locked]
    public $targetDeleteId = null;

    public $showDeleteModal = false;

    // ... existing property definitions ...

    public function confirmDelete(int $id)
    {
        abort_unless(auth()->user()?->hasPermission('cpt.delete'), 403);

        $this->targetDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->targetDeleteId = null;
    }

    public function performDelete()
    {
        abort_unless(auth()->user()?->hasPermission('cpt.delete'), 403);

        if (! $this->targetDeleteId) {
            return;
        }

        $cpt = CustomPostType::findOrFail($this->targetDeleteId);
        $name = $cpt->plural_label;

        // Delete associated meta fields
        $cpt->metaFields()->delete();
        $cpt->delete();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => "Post type '{$name}' has been deleted.",
        ]);

        $this->showDeleteModal = false;
        $this->targetDeleteId = null;
    }

    public function getStatusCountsProperty(): array
    {
        $baseQuery = CustomPostType::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('singular_label', 'like', '%'.$this->search.'%')
                        ->orWhere('plural_label', 'like', '%'.$this->search.'%')
                        ->orWhere('slug', 'like', '%'.$this->search.'%');
                });
            });

        return [
            'all' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('is_active', true)->count(),
            'inactive' => (clone $baseQuery)->where('is_active', false)->count(),
        ];
    }

    public function render()
    {
        $sortField = in_array($this->sortField, ['name', 'singular_label', 'plural_label', 'slug', 'is_active', 'created_at'], true)
            ? $this->sortField
            : 'created_at';
        $sortDirection = strtolower($this->sortDirection) === 'asc' ? 'asc' : 'desc';

        $postTypes = CustomPostType::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('singular_label', 'like', '%'.$this->search.'%')
                        ->orWhere('plural_label', 'like', '%'.$this->search.'%')
                        ->orWhere('slug', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->status !== '', function ($query) {
                if ($this->status === 'active') {
                    $query->where('is_active', true);
                } elseif ($this->status === 'inactive') {
                    $query->where('is_active', false);
                }
            })
            ->orderBy($sortField, $sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.cpt.cpt-table', [
            'postTypes' => $postTypes,
            'statusCounts' => $this->statusCounts,
        ]);
    }
}
