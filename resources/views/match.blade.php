@extends('layout.app')

@section('title','Match #'. substr($game->id, 0, 8))

@section('content')
    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card blue">
                <img src="{{ $game->map->image }}" class="single card-img-top" alt="{{ $game->map->name }}">
                <div class="card-body text-white">
                    <div class="d-flex match-info justify-content-between">
                        <div><strong>Match ID:</strong> #{{ substr($game->id, 0, 8) }}</div>
                        <div><strong>Arena:</strong> {{ $game->map->name }}</div>
                        <div><strong>Played at:</strong> {{ \Carbon\Carbon::createFromTimestampMs($game->creation)->format('d-m-Y H:i:s') }}</div>
                        <div><strong>Duration:</strong> {{ \Carbon\Carbon::createFromTimestampMs($game->duration)->format('i:s') }}</div>
                        <div><strong>Game:</strong> {{ $game->ranked ? 'Ranked' : 'Casual' }}</div>
                    </div>
                </div>
            </div>
        </div>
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

                if($team->placement == 0){
                    $trophy = 'Trophy_classicgold.png';
                } elseif($team->placement == 1){
                    $trophy = 'Trophy_classicsilver.png';
                } elseif($team->placement == 2){
                    $trophy = 'Trophy_classicbronze.png';
                } else {
                    $trophy = 'frank.png';
                }
            @endphp
            <div class="col-md-12 mt-3">
                <div class="card white-matches">
                    <!-- Card-header met teaminformatie -->
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <img src="assets/images/{{ $trophy }}" class="img-fluid align-self-end" alt="Battleball Trophy" style="max-height: 50px;">
                            <h4 class="m-1" style="margin-left: 10px;">{{ $name }}</h4>
                        </div>
                        <img src="assets/images/{{ $img }}" class="img-fluid align-self-end" alt="Battleball Team" style="max-height: 40px; margin-right: 10px;">
                    </div>
                    <!-- Einde Card-header -->
                    <!-- Card-body met teaminformatie -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-borderless table-striped">
                                <thead class="text-center">
                                    <tr>
                                        <th style="width: 200px;">Name</th>
                                        <th>Game Score</th>
                                        <th>Rating adjustment</th>
                                        <th>Tiles Locked</th>
                                        <th>Tiles Stolen</th>
                                        <th>Tiles Cleaned</th>
                                        <th>Tiles Coloured</th>
                                        <th>Tiles Coloured For Opps</th>
                                        <th>Power-ups Pickups</th>
                                        <th>Power-ups Used</th>
                                        <th>Times Stunned</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center">
                                        <td class="team-total" style="width: 200px;"></td>
                                        <td class="team-total">{{ $team->score }}</td>
                                        <td class="team-total"></td>
                                        <td class="team-total">{{ $team->total_tiles_locked }}</td>
                                        <td class="team-total">{{ $team->total_tiles_stolen }}</td>
                                        <td class="team-total">{{ $team->total_tiles_cleaned }}</td>
                                        <td class="team-total">{{ $team->total_tiles_coloured }}</td>
                                        <td class="team-total">{{ $team->total_tiles_coloured_for_opps }}</td>
                                        <td class="team-total">{{ $team->total_powerups_pickups }}</td>
                                        <td class="team-total">{{ $team->total_powerups_used }}</td>
                                        <td class="team-total">{{ $team->total_times_stunned }}</td>
                                    </tr>
                                @foreach($team->participants as $participant)
                                    <tr class="text-center">
                                        <td class="text-nowrap">
                                            <a href="{{ route('player.show', $participant->player->name) }}" class="text-decoration-none text-dark">
                                                {{ $participant->player->name }}
                                            </a>
                                        </td>
                                        <td>{{ $participant->gamescore }}</td>
                                        <td>{{ $participant->ratingadjustment }}</td>
                                        <td>{{ $participant->totaltileslocked }}</td>
                                        <td>{{ $participant->totaltilesstolen }}</td>
                                        <td>{{ $participant->totaltitelcleaned }}</td>
                                        <td>{{ $participant->totaltitlescoloured }}</td>
                                        <td>{{ $participant->totaltilescolouredforopponnents }}</td>
                                        <td>{{ $participant->totalpoweruppickups }}</td>
                                        <td>{{ $participant->totalpowerupactivations }}</td>
                                        <td>{{ $participant->totaltimestunned }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
