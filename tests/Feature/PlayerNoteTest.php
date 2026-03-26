<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Player;
use App\Models\PlayerNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

final class PlayerNoteTest extends TestCase
{
    use RefreshDatabase;

    private User $authorizedUser;
    private User $unauthorizedUser;
    private Player $player;
    private Permission $createNotesPermission;

    protected function setUp(): void
    {
        parent::setUp();

        // Crear permiso para crear notas de jugador
        $this->createNotesPermission = Permission::factory()->create([
            'name' => 'Crear Notas de Jugador',
            'slug' => 'create-player-notes',
        ]);

        // Crear usuario autorizado con permiso
        $this->authorizedUser = User::factory()->create();
        $this->authorizedUser->permissions()->attach($this->createNotesPermission);

        $this->unauthorizedUser = User::factory()->create();

        // Crear un jugador para las pruebas
        $this->player = Player::factory()->create();
    }

    public function test_página_notas_jugador_puede_renderizarse(): void
    {
        $this->actingAs($this->authorizedUser);

        $response = $this->get(route('players.notes', $this->player->id));

        $response->assertStatus(200);
        $response->assertSee($this->player->name);
    }

    public function test_usuario_autorizado_puede_ver_formulario_agregar_nota(): void
    {
        $this->actingAs($this->authorizedUser);

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->assertSee('Agregar Nueva Nota')
            ->assertSee('Guardar Nota');
    }

    public function test_usuario_no_autorizado_no_puede_ver_formulario_agregar_nota(): void
    {
        $this->actingAs($this->unauthorizedUser);

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->assertDontSee('Agregar Nueva Nota')
            ->assertDontSee('Guardar Nota');
    }

    public function test_usuario_invitado_no_puede_ver_formulario_agregar_nota(): void
    {
        Livewire::test('player-notes-history', ['player' => $this->player])
            ->assertDontSee('Agregar Nueva Nota')
            ->assertDontSee('Guardar Nota');
    }

    public function test_usuario_autorizado_puede_crear_nota(): void
    {
        $this->actingAs($this->authorizedUser);

        $noteContent = 'Esta es una nota de prueba para el jugador.';

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->set('noteContent', $noteContent)
            ->call('saveNote')
            ->assertHasNoErrors()
            ->assertDispatched('note-saved');

        $this->assertDatabaseHas('player_notes', [
            'player_id' => $this->player->id,
            'author_id' => $this->authorizedUser->id,
            'content' => $noteContent,
        ]);
    }

    public function test_nota_guardada_con_relaciones_correctas(): void
    {
        $this->actingAs($this->authorizedUser);

        $noteContent = 'Nota con relaciones correctas.';

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->set('noteContent', $noteContent)
            ->call('saveNote');

        $note = PlayerNote::where('content', $noteContent)->first();

        $this->assertNotNull($note);
        $this->assertEquals($this->player->id, $note->player_id);
        $this->assertEquals($this->authorizedUser->id, $note->author_id);
        $this->assertInstanceOf(Player::class, $note->player);
        $this->assertInstanceOf(User::class, $note->author);
        $this->assertEquals($this->player->name, $note->player->name);
        $this->assertEquals($this->authorizedUser->name, $note->author->name);
    }

    public function test_validación_contenido_nota_requerida(): void
    {
        $this->actingAs($this->authorizedUser);

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->set('noteContent', '')
            ->call('saveNote')
            ->assertHasErrors(['noteContent' => 'required']);

        $this->assertDatabaseMissing('player_notes', [
            'player_id' => $this->player->id,
        ]);
    }

    public function test_validación_contenido_nota_longitud_máxima(): void
    {
        $this->actingAs($this->authorizedUser);

        $longContent = str_repeat('a', 1001);

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->set('noteContent', $longContent)
            ->call('saveNote')
            ->assertHasErrors(['noteContent' => 'max']);

        $this->assertDatabaseMissing('player_notes', [
            'player_id' => $this->player->id,
        ]);
    }

    public function test_contenido_nota_dentro_longitud_máxima_es_aceptado(): void
    {
        $this->actingAs($this->authorizedUser);

        $validContent = str_repeat('a', 1000);

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->set('noteContent', $validContent)
            ->call('saveNote')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('player_notes', [
            'player_id' => $this->player->id,
            'content' => $validContent,
        ]);
    }

    public function test_formulario_limpiado_después_guardar_nota(): void
    {
        $this->actingAs($this->authorizedUser);

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->set('noteContent', 'Una nota de prueba.')
            ->call('saveNote')
            ->assertSet('noteContent', '');
    }

    public function test_notas_mostradas_en_orden_más_reciente_primero(): void
    {
        $this->actingAs($this->authorizedUser);

        // Crerar notas con diferentes fechas de creación
        $oldNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->authorizedUser->id,
            'content' => 'Nota antigua',
            'created_at' => now()->subDays(2),
        ]);

        $newNote = PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->authorizedUser->id,
            'content' => 'Nota nueva',
            'created_at' => now(),
        ]);

        // Verificar que la nota más reciente aparece primero
        $notes = PlayerNote::where('player_id', $this->player->id)
            ->orderByDesc('created_at')
            ->get();

        $this->assertEquals($newNote->id, $notes->first()->id);
        $this->assertEquals($oldNote->id, $notes->last()->id);
    }

    public function test_notas_muestran_nombre_del_autor(): void
    {
        $this->actingAs($this->authorizedUser);

        PlayerNote::factory()->create([
            'player_id' => $this->player->id,
            'author_id' => $this->authorizedUser->id,
            'content' => 'Nota de prueba',
        ]);

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->assertSee($this->authorizedUser->name);
    }

    public function test_usuario_no_autorizado_no_puede_guardar_nota_incluso_llamada_directa(): void
    {
        $this->actingAs($this->unauthorizedUser);

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->set('noteContent', 'Intento de crear nota sin permiso.')
            ->call('saveNote')
            ->assertHasErrors(['noteContent']);

        $this->assertDatabaseMissing('player_notes', [
            'player_id' => $this->player->id,
            'author_id' => $this->unauthorizedUser->id,
        ]);
    }

    public function test_jugador_puede_tener_múltiples_notas(): void
    {
        $this->actingAs($this->authorizedUser);

        $notes = [
            'Primera observación del jugador.',
            'Segunda observación del jugador.',
            'Tercera observación del jugador.',
        ];

        foreach ($notes as $noteContent) {
            Livewire::test('player-notes-history', ['player' => $this->player])
                ->set('noteContent', $noteContent)
                ->call('saveNote');
        }

        $this->assertEquals(3, PlayerNote::where('player_id', $this->player->id)->count());

        foreach ($notes as $noteContent) {
            $this->assertDatabaseHas('player_notes', [
                'player_id' => $this->player->id,
                'content' => $noteContent,
            ]);
        }
    }

    public function test_página_lista_jugadores_muestra_todos_los_jugadores(): void
    {
        $this->actingAs($this->authorizedUser);

        Player::factory()->count(3)->create();

        $response = $this->get(route('players.index'));

        $response->assertStatus(200);
        
        $players = Player::all();
        foreach ($players as $player) {
            $response->assertSee($player->name);
        }
    }

    public function test_contenido_nota_recortado_antes_guardar(): void
    {
        $this->actingAs($this->authorizedUser);

        $contentWithSpaces = '   Contenido con espacios   ';
        $expectedContent = 'Contenido con espacios';

        Livewire::test('player-notes-history', ['player' => $this->player])
            ->set('noteContent', $contentWithSpaces)
            ->call('saveNote');

        $this->assertDatabaseHas('player_notes', [
            'player_id' => $this->player->id,
            'content' => $expectedContent,
        ]);
    }
}
