<?php

namespace App\Livewire;

use App\Jobs\RefreshMatchDataJob;
use App\Models\Game;
use App\Models\Player;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class PlayerGamesTable extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $paginationTheme = 'simple-bootstrap';

    public bool $isRefreshing = false;
    public bool $autoPollAfterRefresh = false;
    public int $pollCount = 0;
    public ?string $notificationMessage = null;
    public bool $refreshDisabled = false;
    public bool $showOnlyRanked = false;

    public $playerId;

    public function mount()
    {
        $key = 'player-refresh:' . $this->playerId . ':' . request()->ip();

        if (cache()->has($key)) {
            $this->refreshDisabled = true;
        }
    }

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
        $key = 'player-refresh:' . $this->playerId . ':' . request()->ip();

        if (cache()->has($key)) {
            $this->refreshDisabled = true;
            return;
        }

        // Zet lock in cache voor 60 seconden
        cache()->put($key, true, now()->addSeconds(60));
        $this->refreshDisabled = true;

        $this->isRefreshing = true;

        $player = Player::find($this->playerId);

        if ($player) {
            Log::info("Dispatching FetchMatchDataJob for player {$player->id}");
            RefreshMatchDataJob::dispatchSync($player);
            $this->resetPage();

            $this->autoPollAfterRefresh = true;
        }

        $this->isRefreshing = false;
    }

    public function resetAutoPoll()
    {
        $this->pollCount++;

        if ($this->pollCount >= 3) {
            $this->autoPollAfterRefresh = false;
            $this->notificationMessage = null;
        }
    }

    public function toggleRanked()
    {
        $this->showOnlyRanked = !$this->showOnlyRanked;
        $this->resetPage(); // reset naar pagina 1 bij wissel
    }

    public function render()
    {
        $player = Player::with('statCorrections')->find($this->playerId);

        // Alle echte games ophalen (zonder paginate!)
        $games = Game::with(['participants.player', 'teams.participants.player'])
            ->whereHas('participants', function ($q) {
                $q->where('player_id', $this->playerId);
            })
            ->when($this->showOnlyRanked, function ($q) {
                $q->where('ranked', true);
            })
            ->orderBy('creation', 'desc')
            ->get();

        // Correcties ophalen en omzetten naar "fake" games
        $eloCorrections = $player->statCorrections
            ->where('type', 'elo')
            ->map(function ($correction) use ($player) {
                return (object)[
                    'id' => 'correction-' . $correction->id,
                    'creation' => $correction->created_at->timestamp * 1000,
                    'duration' => 0,
                    'ranked' => true,
                    'is_correction' => true,
                    'participants' => collect([
                        (object)[
                            'player_id' => $player->id,
                            'gamescore' => '',
                            'ratingadjustment' => $correction->value,
                        ]
                    ])
                ];
            });

        // Combineer en sorteer op datum (nieuwste eerst)
        $combined = $eloCorrections->merge($games)->sortByDesc('creation')->values();

        // Handmatige paginering
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $combined->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginated = new LengthAwarePaginator(
            $currentItems,
            $combined->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'pageName' => 'page']
        );

        return view('livewire.player-games-table', [
            'games' => $paginated
        ]);
    }

}
