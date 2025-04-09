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
    function waitForTooltipsAndInit() {
        const observer = new MutationObserver((mutations, obs) => {
            const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            if (tooltipEls.length > 0) {
                tooltipEls.forEach(el => {
                    new bootstrap.Tooltip(el);
                });
                obs.disconnect(); // Stop observer na init
            }
        });

        // Observeer het hele document op veranderingen
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        waitForTooltipsAndInit();
    });

    document.addEventListener('livewire:navigated', () => {
        waitForTooltipsAndInit();
    });
</script>
@endpush


