@extends('layout.app')

@section('title', $player->name)

@section('content')
    <div class="row pt-3">
        <div class="col-md-3">
            <div class="card blue mb-3">
                <div class="card-body text-white text-center">
                    <div class="row">
                        <div class="col-md-12">
                            @if($player->figureString)
                                <img src="https://habboden.com/habbo-imaging/{{ $player->name }}?action=wav&crr=0&gesture=sml" alt="Image of {{ $player->name }}" style="height: 220px; width: auto">
                            @else
                                <img src="assets/images/bb-avatar.png" alt="Battleball player">
                            @endif
                            <h4 class="card-title mt-2">
                                {{ $player->name }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-grid mt-2">
                <a href="{{ route('player.show', $player->name) }}" class="btn btn-outline-dark btn-lg mb-3" type="button">{{ __('Back to profile') }}</a>
            </div>
            <div class="card yellow mb-3">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Ranked history') }}</h4>
                    <div class="d-flex flex-column">
                        @foreach($player->tournamentRanks as $tournament => $rank)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $tournament }}</span>
                                <span>#{{ $rank ? $rank : __('No ranking') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card yellow mb-3">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Frequently Played With') }}</h4>
                    <div class="d-flex flex-column">
                        @foreach($frequentlyPlayedWithPlayers as $player)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $player->name }}</span>
                                <span>{{ $player->matches_played_together }} games</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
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
                    <div class="d-flex match-info justify-content-between">
                        <div><h4>Ranked Statistics</h4></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card white text-center">
                        <div class="card-body">
                            <div class="row">
                                <div class="col">
                                    <span class="h2 font-weight-bold mb-0">{{ $totalRankedGames }}</span>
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
                                    <span class="h2 font-weight-bold mb-0">{{ $totalRankedScore }}</span>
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
                                    <span class="h2 font-weight-bold mb-0">{{ $averageRankedscore }}</span>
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
                                    <span class="h2 font-weight-bold mb-0">{{ $totalRankedDuration }}</span>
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
                                    <span class="h2 font-weight-bold mb-0">{{ ($highestRankedscore) ? $highestRankedscore : '-' }}</span>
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
                                    <span class="h2 font-weight-bold mb-0">{{ ($lowestRankedscore) ? $lowestRankedscore : '-' }}</span>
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
                                    <span class="h2 font-weight-bold mb-0">{{ $totalRankedWins }}</span>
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
                                    <span class="h2 font-weight-bold mb-0">{{ $totalRankedWinratio }}%</span>
                                    <h5 class="card-title text-uppercase text-muted mb-0">{{ __('Winratio') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
