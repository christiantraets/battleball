@extends('layout.app')

@section('content')
    <div class="row pt-3">
        <div class="col-md-3">
            <div class="card blue">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-0">{{ __('Games Today') }}</h5>
                        <p class="h5 mb-0">{{ $gamesToday }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card blue">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-0">{{ __('Games Yesterday') }}</h5>
                        <p class="h5 mb-0">{{ $gamesYesterday }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card blue">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-0">{{ __('Total Games') }}</h5>
                        <p class="h5 mb-0">{{ $totalGames }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card blue">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-0">{{ __('Total Players') }}</h5>
                        <p class="h5 mb-0">{{ $totalPlayers }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <livewire:recent-matches />
@endsection
