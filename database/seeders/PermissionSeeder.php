<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

final class PermissionSeeder extends Seeder
{
    /**
     * Seed the permissions table.
     */
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'Crear Notas de Jugador',
                'slug' => 'create-player-notes',
                'description' => 'Permite crear nuevas notas en el historial de jugadores.',
            ],
            [
                'name' => 'Ver Notas de Jugador',
                'slug' => 'view-player-notes',
                'description' => 'Permite visualizar las notas del historial de jugadores.',
            ],
            [
                'name' => 'Eliminar Notas de Jugador',
                'slug' => 'delete-player-notes',
                'description' => 'Permite eliminar notas del historial de jugadores.',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }
    }
}
