<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Player;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Player>
 */
final class PlayerFactory extends Factory
{
    protected $model = Player::class;

    /**
     * Lista de nombres realistas de jugadores de fútbol
     */
    private array $playerNames = [
        'Lionel Messi',
        'Cristiano Ronaldo',
        'Lucho Diaz',
        'Neymar Jr',
        'Luka Modrić',
        'Kevin De Bruyne',
        'Erling Haaland',
        'Vinícius Jr',
        'James Rodríguez',
        'Robert Lewandowski',
        'Sergio Ramos',
        'Andrés Iniesta',
        'Xavi Hernández',
        'Gerard Piqué',
        'Sergio Busquets',
        'Luis Suárez',
        'Antoine Griezmann',
        'Radamel Falcao',
        'Gavi López',
        'Pibe Valderrama',
    ];

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $positions = ['Portero', 'Defensa', 'Mediocampista', 'Delantero'];

        return [
            'name' => fake()->unique()->randomElement($this->playerNames),
            'email' => fake()->unique()->safeEmail(),
            'position' => fake()->randomElement($positions),
            'birth_date' => fake()->dateTimeBetween('-35 years', '-18 years'),
        ];
    }
}
