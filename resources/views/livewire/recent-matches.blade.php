<div class="row pt-3">
    @foreach($games as $game)
        @php
            $participants = $game->teams->map(function($team) {
                return $team->participants;
            })->map(function($participants) {
                return $participants->count();
            })->implode(' vs ')
        @endphp
        <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
            <div class="card blue">
                <img src="{{ $game->map->image }}" class="card-img-top" alt="Battleball Map">
                <div class="card-body text-white">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                {{ __('Duration') }}: {{ \Carbon\Carbon::createFromTimestampMs($game->duration)->format('i:s') }}
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                {{ __('Teams') }}: {{ $game->teams->count() }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                {{ __('Ranked') }}: {{ $game->ranked ? 'Yes' : 'No' }}
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                {{ __('Team Comp') }}: {{ $participants }}
                            </div>
                        </div>
                    </div>
                    <div class="d-flex mt-2">
                        <button class="btn btn-outline-dark btn-sm flex-grow-1 me-2" type="button" data-bs-toggle="collapse" data-bs-target="#matchDetails{{ $game->id }}" aria-expanded="false" aria-controls="matchDetails{{ $game->id }}">
                            {{ __('Match Summary') }}
                        </button>
                        <a href="{{ route('matches.show', ['match' => $game->id]) }}" class="btn btn-success btn-sm flex-grow-1" type="button">{{ __('View match') }}</a>
                    </div>

                    <div class="collapse mt-3" id="matchDetails{{ $game->id }}">
                        <div class="card white-matches p-3">

                            @foreach($game->teams as $team)
                                @php
                                    if($team->teamid == 0){
                                        $name   = 'Red Team';
                                        $img    = 'RedBouncer.png';
                                    } elseif($team->teamid == 1){
                                        $name = 'Blue Team';
                                        $img = 'BlueBouncer.png';
                                    } elseif($team->teamid == 2){
                                        $name = 'Yellow Team';
                                        $img = 'YellowBouncer.png';
                                    } elseif($team->teamid == 3){
                                        $name = 'Green Team';
                                        $img = 'GreenBouncer.png';
                                    }
                                @endphp

                                <div class="team-section">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center">
                                            <img src="assets/images/{{ $img }}" class="img-fluid" alt="Battleball Team" style="max-height: 30px;">
                                            <h6 class="m-0 ms-2">{{ $name }}</h6>
                                            @if($team->win)
                                                <span class="badge bg-success ms-2">{{ __('Winner') }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="badge bg-black">{{ __('Score') }}: {{ $team->score }}</span>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="width: 35%;">{{ __('Player') }}</th>
                                                    <th style="width: 25%;" class="text-center">{{ __('Game Score') }}</th>
                                                    <th style="width: 25%;" class="text-center">{{ __('ELO Adjustment') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($team->participants as $participant)
                                                    <tr>
                                                        <td style="width: 35%;"><a class="text-decoration-none text-dark" href="{{ route('player.show', $participant->player->name) }}">{{ $participant->player->name }}</a></td>
                                                        <td style="width: 25%;" class="text-center">{{ $participant->gamescore }}</td>
                                                        <td style="width: 25%;" class="text-center">
                                                            @if($participant->ratingadjustment)
                                                                <span class="{{ $participant->ratingadjustment > 0 ? 'text-success' : 'text-danger' }}">
                                                                    {{ $participant->ratingadjustment > 0 ? '+' : '' }}{{ $participant->ratingadjustment }}
                                                                </span>
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <small class="text-white"><em>{{ __('Played at') }}: {{ \Carbon\Carbon::createFromTimestampMs($game->creation)->diffForHumans() }}</em></small>
                </div>

            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-center">
        {{ $games->links() }}
    </div>
</div>
