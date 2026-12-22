<?php

namespace App\Livewire\Admin\Components;

use App\Models\CptEntry;
use App\Models\EditorialNote;
use App\Models\Page;
use Livewire\Attributes\Locked;
use Livewire\Component;

class EditorialNotesBox extends Component
{
    protected const ALLOWED_NOTABLE_TYPES = [
        Page::class,
        CptEntry::class,
        'Plugins\\Posts\\Models\\Post',
    ];

    #[Locked]
    public string $notableType = '';

    #[Locked]
    public int $notableId = 0;

    public string $newNote = '';

    protected function validateNotableType(string $type): void
    {
        abort_unless(in_array($type, self::ALLOWED_NOTABLE_TYPES, true) && class_exists($type), 422);
    }

    public function mount(string $notableType, int $notableId)
    {
        $this->validateNotableType($notableType);
        $this->notableType = $notableType;
        $this->notableId = $notableId;
    }

    public function addNote()
    {
        abort_unless(auth()->check(), 403);
        $this->validateNotableType($this->notableType);

        $this->validate([
            'newNote' => 'required|string|max:1000',
        ]);

        EditorialNote::create([
            'noteable_type' => $this->notableType,
            'noteable_id' => $this->notableId,
            'user_id' => auth()->id(),
            'note' => $this->newNote,
        ]);

        $this->newNote = '';
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Editorial note added.']);
    }

    public function deleteNote(int $noteId)
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);
        $this->validateNotableType($this->notableType);

        $note = EditorialNote::where('noteable_type', $this->notableType)
            ->where('noteable_id', $this->notableId)
            ->findOrFail($noteId);

        abort_unless(
            $note->user_id === $user->id
            || $user->isSuperAdmin()
            || $user->hasRole('admin')
            || $user->hasRole('super-admin'),
            403
        );

        $note->delete();
        $this->dispatch('notify', ['type' => 'success', 'message' => 'Note deleted.']);
    }

    public function render()
    {
        $notes = $this->notableType !== '' && in_array($this->notableType, self::ALLOWED_NOTABLE_TYPES, true)
            ? EditorialNote::with('user')
                ->where('noteable_type', $this->notableType)
                ->where('noteable_id', $this->notableId)
                ->latest()
                ->get()
            : collect();

        return view('livewire.admin.components.editorial-notes-box', [
            'notes' => $notes,
        ]);
    }
}
