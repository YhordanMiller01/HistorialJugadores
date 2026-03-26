<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Player;
use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class DemoDataSeeder extends Seeder
{
    /**
     * Seed demo data for testing purposes.
     */
    public function run(): void
    {
        // Create admin user with permission
        $adminUser = User::factory()->create([
            'name' => 'Admin Usuario',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create regular user without permission
        $regularUser = User::factory()->create([
            'name' => 'Usuario Regular',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);

        // Assign permission to admin
        $createNotesPermission = Permission::where('slug', 'create-player-notes')->first();
        if ($createNotesPermission) {
            $adminUser->permissions()->attach($createNotesPermission);
        }

        // Create sample players
        $players = Player::factory()->count(5)->create();

        // Create notes for each player
        foreach ($players as $player) {
            PlayerNote::factory()
                ->count(rand(2, 5))
                ->forPlayer($player)
                ->byAuthor($adminUser)
                ->create();
        }
    }
}
