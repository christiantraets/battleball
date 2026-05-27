<div class="card yellow mb-3">
    <div class="card-body">
        <h4 class="card-title">{{ __('Ranked history') }}</h4>
        <div class="d-flex flex-column">
            @foreach($ranks as $tournament => $rank)
                <div class="d-flex justify-content-between mb-2">
                    <span>{{ $tournament }}</span>
                    <span>#{{ $rank ? $rank : __('No ranking') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
