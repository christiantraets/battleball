<div>
    @if($latestRankedStats)
        <div class="card yellow mb-3">
            <div class="card-body">
                <h4 class="card-title">{{ __('Ranked Statistics') }}</h4>
                <div class="d-flex flex-column">
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ __('Games') }}</span>
                        <span>{{ $latestRankedStats['total_games'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ __('Play time') }}</span>
                        <span>{{ $latestRankedStats['total_duration'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ __('Rating') }}</span>
                        <span>{{ $latestRankedStats['total_elo'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card yellow mb-3">
        <div class="card-body">
            <h4 class="card-title">{{ __('Statistics') }}</h4>
            <div class="d-flex flex-column">
                <div class="d-flex justify-content-between mb-2">
                    <span>{{ __('Total games') }}</span>
                    <span>{{ $totalGames }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>{{ __('Total score') }}</span>
                    <span>{{ $totalScore }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>{{ __('Play time') }}</span>
                    <span>{{ $totalDuration }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card yellow mb-3">
        <div class="card-body">
            <h4 class="card-title">{{ __('Frequently Played With') }}</h4>
            <div class="d-flex flex-column">
                @foreach($frequentlyPlayedWithPlayers as $Favoplayer)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $Favoplayer->name }}</span>
                        <span>{{ $Favoplayer->matches_played_together }} games</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
