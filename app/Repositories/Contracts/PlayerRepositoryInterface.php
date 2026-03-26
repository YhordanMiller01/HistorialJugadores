<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Player;
use Illuminate\Database\Eloquent\Collection;

interface PlayerRepositoryInterface
{
    /**
     * Get all players.
     *
     * @return Collection<int, Player>
     */
    public function getAll(): Collection;

    /**
     * Find a player by ID.
     */
    public function findById(int $id): ?Player;

    /**
     * Create a new player.
     *
     * @param array{name: string, email: string, position?: string, birth_date?: string} $data
     */
    public function create(array $data): Player;
}
