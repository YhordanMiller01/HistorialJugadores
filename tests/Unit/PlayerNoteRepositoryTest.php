<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\DataTransferObjects\CreatePlayerNoteData;
use App\Models\Player;
use App\Models\PlayerNote;
use App\Models\User;
use App\Repositories\PlayerNoteRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Unit tests for PlayerNoteRepository.
 * Tests repository methods in isolation.
 */
final class PlayerNoteRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private PlayerNoteRepository $repository;
    private Player $player;
    private User $author;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = new PlayerNoteRepository(new PlayerNote());
        $this->player = Player::factory()->create();
        $this->author = User::factory()->create();
    }

    public function test_crear_nota_jugador(): void
    {
        $data = new CreatePlayerNoteData(
            playerId: $this->player->id,
            authorId: $this->author->id,
            content: 'Contenido de nota de prueba',
        );

        $note = $this->repository->create($data);

        $this->assertInstanceOf(PlayerNote::class, $note);
        $this->assertDatabaseHas('player_notes', [
            'id' => $note->id,
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
            'content' => 'Contenido de nota de prueba',
        ]);
    }

    public function test_obtener_por_jugador_retorna_solo_notas_del_jugador(): void
    {
        $otherPlayer = Player::factory()->create();

        // Crear notas para el jugador de prueba
        PlayerNote::factory()->count(3)->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
        ]);

        // Crear notas para otro jugador
        PlayerNote::factory()->count(2)->create([
            'player_id' => $otherPlayer->id,
            'author_id' => $this->author->id,
        ]);

        $notes = $this->repository->getByPlayerId($this->player->id);

        $this->assertCount(3, $notes);
        $notes->each(fn (PlayerNote $note) => 
            $this->assertEquals($this->player->id, $note->player_id)
        );
    }

    public function test_obtener_por_jugador_ordena_por_fecha_descendente(): void
    {
        $oldNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
            'created_at' => now()->subDays(5),
        ]);

        $newNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
            'created_at' => now(),
        ]);

        $middleNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
            'created_at' => now()->subDays(2),
        ]);

        $notes = $this->repository->getByPlayerId($this->player->id);

        $this->assertEquals($newNote->id, $notes[0]->id);
        $this->assertEquals($middleNote->id, $notes[1]->id);
        $this->assertEquals($oldNote->id, $notes[2]->id);
    }

    public function test_obtener_por_jugador_carga_autor_relacionado(): void
    {
        PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
        ]);

        $notes = $this->repository->getByPlayerId($this->player->id);

        $this->assertTrue($notes->first()->relationLoaded('author'));
        $this->assertEquals($this->author->name, $notes->first()->author->name);
    }

    public function test_buscar_por_id_retorna_nota_cuando_existe(): void
    {
        $note = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
        ]);

        $foundNote = $this->repository->findById($note->id);

        $this->assertNotNull($foundNote);
        $this->assertEquals($note->id, $foundNote->id);
    }

    public function test_buscar_por_id_retorna_nulo_cuando_no_existe(): void
    {
        $foundNote = $this->repository->findById(99999);

        $this->assertNull($foundNote);
    }

    public function test_eliminar_remueve_nota_de_base_datos(): void
    {
        $note = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->author->id,
        ]);

        $result = $this->repository->delete($note->id);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('player_notes', ['id' => $note->id]);
    }

    public function test_eliminar_retorna_falso_cuando_nota_no_existe(): void
    {
        $result = $this->repository->delete(99999);

        $this->assertFalse($result);
    }
}
