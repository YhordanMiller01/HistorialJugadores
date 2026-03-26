<?php

declare(strict_types=1);

namespace App\Repositories;

use App\DataTransferObjects\CreatePlayerNoteData;
use App\Models\PlayerNote;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

final class PlayerNoteRepository implements PlayerNoteRepositoryInterface
{
    public function __construct(
        private readonly PlayerNote $model
    ) {}

    /**
     * @inheritDoc
     */
    public function getByPlayerId(int $playerId): Collection
    {
        return $this->model
            ->newQuery()
            ->with('author:id,name')
            ->where('player_id', $playerId)
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function create(CreatePlayerNoteData $data): PlayerNote
    {
        return $this->model->newQuery()->create($data->toArray());
    }

    /**
     * @inheritDoc
     */
    public function findById(int $id): ?PlayerNote
    {
        return $this->model->newQuery()->find($id);
    }

    /**
     * @inheritDoc
     */
    public function delete(int $id): bool
    {
        return (bool) $this->model
            ->newQuery()
            ->where('id', $id)
            ->delete();
    }
}
