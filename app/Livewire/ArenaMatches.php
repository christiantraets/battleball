<?php

namespace App\Livewire;

use App\Models\Game;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class ArenaMatches extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $paginationTheme = 'bootstrap'; // Optioneel, voor Bootstrap-styling

    public $id;

    public function mount($id)
    {
        $this->id = $id;
    }

    public function render()
    {
        $games = Game::with(['map', 'teams.participants.player'])
            ->where('map_id', $this->id)
            ->orderBy('creation', 'desc')
            ->paginate(10);

        return view('livewire.arena-matches', ['games' => $games]);
    }
}
