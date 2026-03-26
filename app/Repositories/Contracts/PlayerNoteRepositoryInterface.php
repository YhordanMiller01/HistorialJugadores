<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DataTransferObjects\CreatePlayerNoteData;
use App\Models\PlayerNote;
use Illuminate\Database\Eloquent\Collection;

interface PlayerNoteRepositoryInterface
{
    /**
     * Get all notes for a specific player, ordered by most recent first.
     *
     * @return Collection<int, PlayerNote>
     */
    public function getByPlayerId(int $playerId): Collection;

    /**
     * Create a new player note.
     */
    public function create(CreatePlayerNoteData $data): PlayerNote;

    /**
     * Find a note by its ID.
     */
    public function findById(int $id): ?PlayerNote;

    /**
     * Delete a note by its ID.
     */
    public function delete(int $id): bool;
}
