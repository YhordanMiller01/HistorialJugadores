<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Player;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

final class PlayerController extends Controller
{
    public function __construct(
        private readonly PlayerRepositoryInterface $playerRepository
    ) {}

    /**
     * Display a listing of all players.
     */
    public function index(): View
    {
        $players = $this->playerRepository->getAll();

        return view('players.index', compact('players'));
    }

    /**
     * Display the notes history for a specific player.
     */
    public function showNotes(int $playerId): View|RedirectResponse
    {
        $player = $this->playerRepository->findById($playerId);

        if (!$player) {
            return redirect()
                ->route('players.index')
                ->with('error', 'Jugador no encontrado.');
        }

        return view('players.notes', compact('player'));
    }
}
