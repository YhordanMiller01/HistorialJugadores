<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Player;
use App\Models\PlayerNote;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\On;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use Rappasoft\LaravelLivewireTables\Views\Filters\SelectFilter;

/**
 * DataTable component for displaying player notes with search, filter and pagination.
 */
class PlayerNotesTable extends DataTableComponent
{
    protected $model = PlayerNote::class;

    public Player $player;

    public function mount(Player $player): void
    {
        $this->player = $player;
    }

    /**
     * Refresh the table when a note is saved.
     */
    #[On('refresh-notes-table')]
    public function refreshTable(): void
    {
        $this->resetPage();
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setPerPageAccepted([5, 10, 25, 50])
            ->setPerPage(10)
            ->setSearchEnabled()
            ->setSearchPlaceholder('Buscar por autor o contenido...')
            ->setFiltersEnabled()
            ->setFilterLayoutPopover()
            ->setEmptyMessage('No hay notas registradas para este jugador.');
    }

    public function builder(): Builder
    {
        return PlayerNote::query()
            ->where('player_id', $this->player->id)
            ->with(['author']);
    }

    public function columns(): array
    {
        return [
            Column::make('Autor', 'author.name')
                ->sortable()
                ->searchable()
                ->format(function ($value, $row) {
                    $email = e($row->author?->email ?? '');
                    return '<div>
                        <div class="font-medium text-gray-900">' . e($value ?? 'Usuario eliminado') . '</div>
                        <div class="text-gray-500 text-xs">' . $email . '</div>
                    </div>';
                })
                ->html(),

            Column::make('Contenido', 'content')
                ->sortable()
                ->searchable()
                ->format(function ($value) {
                    $truncated = strlen($value) > 100 ? substr($value, 0, 100) . '...' : $value;
                    return '<div class="max-w-md text-sm text-gray-900" title="' . e($value) . '">' . e($truncated) . '</div>';
                })
                ->html(),

            Column::make('Fecha', 'created_at')
                ->sortable()
                ->format(function ($value) {
                    return '<div>
                        <div class="text-gray-900">' . $value->format('d/m/Y H:i') . '</div>
                        <div class="text-gray-500 text-xs">' . $value->diffForHumans() . '</div>
                    </div>';
                })
                ->html(),
        ];
    }

    public function filters(): array
    {
        return [
            SelectFilter::make('Periodo')
                ->options([
                    '' => 'Todos',
                    'today' => 'Hoy',
                    'week' => 'Últimos 7 días',
                    'month' => 'Este mes',
                ])
                ->filter(function (Builder $builder, string $value) {
                    if ($value === 'today') {
                        $builder->whereDate('player_notes.created_at', today());
                    } elseif ($value === 'week') {
                        $builder->where('player_notes.created_at', '>=', now()->subDays(7));
                    } elseif ($value === 'month') {
                        $builder->whereMonth('player_notes.created_at', now()->month)
                                ->whereYear('player_notes.created_at', now()->year);
                    }
                }),
        ];
    }
}
