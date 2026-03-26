<?php

declare(strict_types=1);

namespace App\Livewire;

use App\DataTransferObjects\CreatePlayerNoteData;
use App\Models\Player;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Livewire component for managing player notes history.
 * Displays existing notes in a searchable/paginated table and allows authorized users to create new ones.
 */
final class PlayerNotesHistory extends Component
{
    private const PERMISSION_SLUG = 'create-player-notes';
    private const MAX_NOTE_LENGTH = 1000;

    public Player $player;

    #[Validate]
    public string $noteContent = '';

    /**
     * Validation rules for the note content.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'noteContent' => [
                'required',
                'string',
                'min:1',
                'max:' . self::MAX_NOTE_LENGTH,
            ],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'noteContent.required' => 'La nota no puede estar vacía.',
            'noteContent.min' => 'La nota debe tener al menos 1 carácter.',
            'noteContent.max' => 'La nota no puede exceder los ' . self::MAX_NOTE_LENGTH . ' caracteres.',
        ];
    }

    /**
     * Mount the component with the player instance.
     */
    public function mount(Player $player): void
    {
        $this->player = $player;
    }

    /**
     * Resolve the repository from the service container.
     */
    private function resolveRepository(): PlayerNoteRepositoryInterface
    {
        return app(PlayerNoteRepositoryInterface::class);
    }

    /**
     * Computed property: Check if the current user has permission to create notes.
     */
    #[Computed]
    public function canCreateNote(): bool
    {
        $user = Auth::user();

        if ($user === null) {
            return false;
        }

        return $user->hasPermission(self::PERMISSION_SLUG);
    }

    /**
     * Computed property: Get the maximum allowed note length.
     */
    #[Computed]
    public function maxNoteLength(): int
    {
        return self::MAX_NOTE_LENGTH;
    }

    /**
     * Save a new note for the player.
     * Validates permission and input before persisting.
     */
    public function saveNote(): void
    {
        if (!$this->canCreateNote) {
            $this->addError('noteContent', 'No tienes permiso para crear notas.');
            return;
        }

        $this->validate();

        $noteData = new CreatePlayerNoteData(
            playerId: $this->player->id,
            authorId: (int) Auth::id(),
            content: trim($this->noteContent),
        );

        $this->resolveRepository()->create($noteData);

        $this->reset('noteContent');
        $this->dispatch('note-saved');
        $this->dispatch('refresh-notes-table');
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        return view('livewire.player-notes-history');
    }
}
