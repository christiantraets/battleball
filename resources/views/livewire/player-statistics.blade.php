<div class="col-md-9">
    <div class="card blue mb-3">
        <img src="assets/images/promo_battle.gif" class="single card-img-top">
        <div class="card-body text-white">
            <div class="d-flex match-info justify-content-between">
                <div><h4>General Statistics</h4></div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $totalGames }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total Games') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body h-100">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $totalScore }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total Score') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $averageScore }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Average score') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $totalDuration }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Play time') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $highestScore }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Highest score') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $lowestScore }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Lowest score') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $totalWins }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total wins') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $totalWinratio }}%</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Winratio') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3"></div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $totalTilesLocked }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total tiles locked') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $totalTilesStolen }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total tiles stolen') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $totalTilesColoured }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total tiles coloured') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card blue mb-3">
        <div class="card-body text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ __('Ranked Statistics') }}</h4>

                <div style="min-width: 250px">
                    <select wire:model.live="selectedTournamentId" class="form-control form-control-sm mt-1" id="tournamentSelect">
                        @foreach($tournaments as $tournament)
                            <option value="{{ $tournament->id }}">{{ $tournament->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['total_games'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total Games') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['total_score'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total Score') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['total_elo'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total ELO') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['average_score'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Average score') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['total_duration'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Play time') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['highest_score'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Highest score') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['lowest_score'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Lowest score') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['wins'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Total wins') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['winratio'] ?? '-' }}%</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Winratio') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['average_elo'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Average ELO') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['highest_elo'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Highest ELO') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <span class="h2 font-weight-bold mb-0">{{ $rankedStats['lowest_elo'] ?? '-' }}</span>
                            <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Lowest ELO') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <span class="h2 font-weight-bold mb-0">{{ $rankedStats['highest_ratingadjustment'] ?? '-' }}</span>
                    <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Highest Adjustment') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <span class="h2 font-weight-bold mb-0">{{ $rankedStats['lowest_ratingadjustment'] ?? '-' }}</span>
                    <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Lowest Adjustment') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card white text-center">
                <div class="card-body">
                    <span class="h2 font-weight-bold mb-0">{{ $rankedStats['average_ratingadjustment'] ?? '-' }}</span>
                    <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Average Adjustment') }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 mb-3">
            <div class="card white mb-3">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Frequently Played With (Season)') }}</h4>
                    <div class="d-flex flex-column">
                        @if($rankedStats['frequently_played_with'] === null)
                            <div class="text-center">
                                <p>{{ __('No data available') }}</p>
                            </div>
                        @endif
                        @foreach($rankedStats['frequently_played_with'] ?? [] as $player)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $player->name }}</span>
                                <span>{{ $player->matches_played_together }} games</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
