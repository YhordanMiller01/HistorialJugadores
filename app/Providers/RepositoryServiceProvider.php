<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use App\Repositories\PlayerNoteRepository;
use App\Repositories\PlayerRepository;
use Illuminate\Support\ServiceProvider;

final class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * All repository bindings for the application.
     *
     * @var array<class-string, class-string>
     */
    private array $repositories = [
        PlayerNoteRepositoryInterface::class => PlayerNoteRepository::class,
        PlayerRepositoryInterface::class => PlayerRepository::class,
    ];

    /**
     * Register repository bindings.
     */
    public function register(): void
    {
        foreach ($this->repositories as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }
}
