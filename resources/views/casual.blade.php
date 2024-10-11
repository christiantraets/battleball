@extends('layout.app')

@section('title','Casual Leaderboard')

@section('content')
    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card leaderboard-card">
                <div class="card-header leaderboard">
                    <h3 class="leaderboard-inside text-center">Casual Leaderboard (unofficial)</h3>
                </div>

                <div class="card-body">
                    <livewire:casual-leaderboard :lazy="true" />
                </div>
            </div>
        </div>
    </div>
@endsection
