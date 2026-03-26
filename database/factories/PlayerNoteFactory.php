<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Player;
use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlayerNote>
 */
final class PlayerNoteFactory extends Factory
{
    protected $model = PlayerNote::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'player_id' => Player::factory(),
            'author_id' => User::factory(),
            'content' => fake()->paragraphs(rand(1, 3), true),
        ];
    }

    /**
     * Set the player for the note.
     */
    public function forPlayer(Player $player): static
    {
        return $this->state(fn (array $attributes): array => [
            'player_id' => $player->id,
        ]);
    }

    /**
     * Set the author for the note.
     */
    public function byAuthor(User $user): static
    {
        return $this->state(fn (array $attributes): array => [
            'author_id' => $user->id,
        ]);
    }
}
