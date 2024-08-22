@extends('layout.app')

@section('title','Matches')

@section('content')

<div class="row pt-3">
    @foreach($games as $game)
        <div class="col-md-6 mb-3">
            <div class="card blue">
                <div class="card-body text-white">
                    <div class="row">
                        <div class="col-md-4">
                            <img src="{{ $game->map->image }}" alt="{{ $game->map->name }}" class="img-fluid border-5 border-black rounded mb-2">
                        </div>
                        @php(
                        // Haal het aantal spelers uit elke team van een game op
                        $participants = $game->teams->map(function($team) {
                            return $team->participants;
                        })->map(function($participants) {
                            return $participants->count();
                        })->implode(' vs ')
                        )
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between mb-2">
                                {{ __('Played at') }}: {{ \Carbon\Carbon::createFromTimestampMs($game->creation)->diffForHumans() }}
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                {{ __('Duration') }}: {{ \Carbon\Carbon::createFromTimestampMs($game->duration)->format('i:s') }}
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                {{ __('Ranked') }}: {{ $game->ranked ? 'Yes' : 'No' }}
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                {{ __('Teams') }}: {{ $game->teams->count() }}
                            </div>
{{--                            <div class="d-flex justify-content-between mb-1">--}}
{{--                                {{ __('Team Comp') }}: {{ $participants }}--}}
{{--                            </div>--}}
                        </div>
                    </div>
                    <div class="d-grid gap-2 mt-2">
                        <a href="{{ route('matches.show', ['match' => $game->id]) }}" class="btn btn-success btn-sm" type="button">View match</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach




</div>

@endsection
