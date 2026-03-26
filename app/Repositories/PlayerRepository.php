<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Player;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

final class PlayerRepository implements PlayerRepositoryInterface
{
    public function __construct(
        private readonly Player $model
    ) {}

    /**
     * @inheritDoc
     */
    public function getAll(): Collection
    {
        return $this->model
            ->orderBy('name')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function findById(int $id): ?Player
    {
        return $this->model->find($id);
    }

    /**
     * @inheritDoc
     */
    public function create(array $data): Player
    {
        return $this->model->create($data);
    }
}
