<?php

namespace App\Livewire;

use App\Jobs\RefreshMatchDataJob;
use App\Models\Game;
use App\Models\Player;
use App\Models\PlayerStatCorrection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
        $perPage = 10;
        $timestampExpression = match (DB::connection()->getDriverName()) {
            'sqlite' => "CAST(strftime('%s', created_at) AS INTEGER) * 1000",
            'pgsql' => 'CAST(EXTRACT(EPOCH FROM created_at) AS BIGINT) * 1000',
            default => 'UNIX_TIMESTAMP(created_at) * 1000',
        };

        $gameRows = DB::table('games')
            ->join('participants', 'games.id', '=', 'participants.game_id')
            ->where('participants.player_id', $this->playerId)
            ->whereNull('games.deleted_at')
            ->whereNull('participants.deleted_at')
            ->when($this->showOnlyRanked, fn ($query) => $query->where('games.ranked', true))
            ->selectRaw("'game' as row_type, games.id as row_id, games.creation as creation");

        $correctionRows = DB::table('player_stat_corrections')
            ->where('player_id', $this->playerId)
            ->where('type', 'elo')
            ->selectRaw("'correction' as row_type, id as row_id, {$timestampExpression} as creation");

        $paginated = DB::query()
            ->fromSub($gameRows->unionAll($correctionRows), 'player_activity')
            ->orderByDesc('creation')
            ->paginate($perPage);

        $rows = $paginated->getCollection();
        $gameIds = $rows->where('row_type', 'game')->pluck('row_id');
        $correctionIds = $rows->where('row_type', 'correction')->pluck('row_id');

        $gamesById = Game::with(['participants.player', 'teams.participants.player'])
            ->whereIn('id', $gameIds)
            ->get()
            ->keyBy('id');

        $correctionsById = PlayerStatCorrection::whereIn('id', $correctionIds)
            ->get()
            ->keyBy('id');

        $paginated->setCollection($rows->map(function ($row) use ($gamesById, $correctionsById) {
            if ($row->row_type === 'game') {
                return $gamesById->get($row->row_id);
            }

            $correction = $correctionsById->get($row->row_id);

            if (!$correction) {
                return null;
            }

            return (object)[
                'id' => 'correction-' . $correction->id,
                'creation' => $correction->created_at->timestamp * 1000,
                'duration' => 0,
                'ranked' => true,
                'is_correction' => true,
                'participants' => collect([
                    (object)[
                        'player_id' => $this->playerId,
                        'gamescore' => '',
                        'ratingadjustment' => $correction->value,
                    ],
                ]),
            ];
        })->filter()->values());

        return view('livewire.player-games-table', [
            'games' => $paginated
        ]);
    }

}
