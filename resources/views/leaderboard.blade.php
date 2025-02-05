@extends('layout.app')

@section('title','Leaderboard')

@section('content')
    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card leaderboard-card">
                <div class="card-header leaderboard">
                    <h3 class="leaderboard-inside text-center">Leaderboard (unofficial)</h3>
                </div>

                <div class="card-body">
                    <livewire:player-leaderboard :tournamentId="$tournamentId" lazy />
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush
