<?php

declare(strict_types=1);

namespace App\Services;

use App\DataTransferObjects\CreatePlayerNoteData;
use App\Models\PlayerNote;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service class for player notes business logic.
 * Follows Single Responsibility Principle - handles only note-related operations.
 */
final readonly class PlayerNoteService
{
    public function __construct(
        private PlayerNoteRepositoryInterface $repository
    ) {}

    /**
     * Get all notes for a specific player.
     *
     * @return Collection<int, PlayerNote>
     */
    public function getNotesForPlayer(int $playerId): Collection
    {
        return $this->repository->getByPlayerId($playerId);
    }

    /**
     * Create a new note for a player.
     */
    public function createNote(CreatePlayerNoteData $data): PlayerNote
    {
        return $this->repository->create($data);
    }

    /**
     * Find a specific note by ID.
     */
    public function findNote(int $noteId): ?PlayerNote
    {
        return $this->repository->findById($noteId);
    }

    /**
     * Delete a specific note.
     */
    public function deleteNote(int $noteId): bool
    {
        return $this->repository->delete($noteId);
    }
}
