@extends('layout.app')

@section('title','Matches')

@section('content')
<div class="row pt-3">
    <div class="col-md-6">
        <div class="card yellow">
            <div class="card-body">
                Matche info (Id, Duration, Mode)
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card yellow">
            <div class="card-body">
                Image of MapId
            </div>
        </div>
    </div>
</div>

<div class="row pt-3">
    <div class="col-md-6">
        <div class="card blue">
            <div class="card-body">
                <h3 class="card-title text-white">Player 1</h3>
                <p class="card-text text-white">
                    Player 1 Gamescore, TotolTiles, PowerUp, etc.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card blue">
            <div class="card-body">
                <h3 class="card-title text-white">Player 2</h3>
                <p class="card-text text-white">
                    Player 2 Gamescore, TotolTiles, PowerUp, etc.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
