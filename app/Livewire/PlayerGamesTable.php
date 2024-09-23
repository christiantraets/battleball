<?php

namespace App\Livewire;

use App\Models\Game;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class PlayerGamesTable extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $paginationTheme = 'simple-bootstrap';

    public $playerId;

    public function placeholder()
    {
        return <<<'HTML'
        <div class="loading-overlay-active">
            <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
        </div>
        HTML;
    }

    public function refreshData()
    {
        $this->resetPage(); // Reset de paginering wanneer de data wordt vernieuwd
    }

    public function render()
    {
        // Haal alle games op voor de speler met $playerId
        $games = Game::with('participants')
            ->whereHas('participants', function($q) {
                $q->where('player_id', $this->playerId); // Gebruik de juiste playerId
            })
            ->orderBy('creation', 'desc')
            ->paginate(15);

        return view('livewire.player-games-table', [
            'games' => $games
        ]);
    }
}

