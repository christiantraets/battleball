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
                                <img src="https://www.habbo.com/habbo-imaging/avatarimage?figure={{ $player->figureString }}&size=l&direction=2&head_direction=2&crr=0&gesture=sml&frame=1&action=wav">
                            @else
                                <img src="assets/images/bb-avatar.png">
                            @endif
                            <h4 class="card-title mt-3">
                                {{ $player->name }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <h4 class="card-title">{{ __('Statistics') }}</h4>
                    <table class="table table-borderless ">
                        <tbody>
                            <tr>
                                <td>{{ __('Total games') }}</td>
                                <td>{{ $player->games->count() }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('Total ranked score') }}</td>
                                <td>{{ $totalRankedScore }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('Total score') }}</td>
                                <td>{{ $totalScore }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('Play time') }}</td>
                                <td>{{ \Carbon\Carbon::createFromTimestampMs($totalDuration)->format('H:i:s') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <h4 class="card-title">{{ __('Frequently Played With') }}</h4>
                    <table class="table table-borderless ">
                        <tbody>
                        @foreach($freqPlayedWithPlayers as $freqPlayer)
                            <tr>
                                <td>{{ $freqPlayer->name }}</td>
                                <td>{{ $freqPlayer->matches_played_together }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card yellow">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Recent Matches') }}</h4>
                    @if($player->games->isEmpty())
                        <div class="col-md-12">
                            <div class="card red">
                                <div class="card-body">
                                    <p class="card-text">No results (yet)</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <table class="table table-borderless table-striped">
                            <thead>
                            <tr>
                                <th>Datetime</th>
                                <th>{{ __('Personal Score') }}</th>
                                <th>{{ __('Duration') }}</th>
                                <th>{{ __('Ranked') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                            </thead>

                            <tbody>
                                @php($games = $player->games()->orderBy('creation', 'desc')->get())
                                @foreach($games as $game)
                                    @php($participant = $game->participants()->where('player_id', $player->id)->first())
                                    <tr>
                                        <td>{{ \Carbon\Carbon::createFromTimestampMs($game->creation)->format('d-m-Y H:i:s') }}</td>
                                        <td>{{ $participant->gamescore }}</td>
                                        <td>{{ \Carbon\Carbon::createFromTimestampMs($game->duration)->format('i:s') }}</td>
                                        <td>{!! $game->ranked ? '<span class="badge text-bg-warning">Yes</span>' : '<span class="badge text-bg-secondary">No</span>' !!}</td>
                                        <td><a href="{{ route('matches.show', ['match' => $game->id]) }}" class="btn btn-success" id="button-addon2">{{ __('View') }}</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
