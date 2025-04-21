<div>
    <div id="recent-matches" class="d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('Recent Matches') }}</h3>

        <button
            wire:click="refreshData"
            wire:loading.attr="disabled"
            wire:target="refreshData"
            @disabled($refreshDisabled || $autoPollAfterRefresh)
            class="btn btn-outline-dark mb-2"
        >
        <span wire:loading.remove wire:target="refreshData">
            @if ($notificationMessage || $autoPollAfterRefresh)
                {{ __('Please wait...') }}
            @else
                {{ __('Refresh') }}
            @endif
        </span>
            <span wire:loading wire:target="refreshData">{{ __('Refreshing...') }}</span>
        </button>
    </div>

    @if ($autoPollAfterRefresh)
        <div class="alert alert-info mb-3">
            {{ __('If there are new matches, they will now be processed. Please wait a few seconds...') }}
        </div>
    @endif

    @if ($notificationMessage)
        <div class="alert alert-warning mb-3">
            {{ $notificationMessage }}
        </div>
    @endif

    {{-- LAAD INDICATOR --}}
    <div wire:loading.class="loading-overlay-active" wire:target="refreshData" class="loading-overlay">
        <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
    </div>

    <div class="row pt-3">
        @foreach($games as $game)
            @php
                $participant = $game->participants->where('player_id', $playerId)->first();
                $isCorrection = isset($game->is_correction);
            @endphp

            <div class="col-12 mb-3">
                <div class="card {{ $isCorrection ? 'yellow' : 'blue' }}">
                    <div class="card-body {{ $isCorrection ? '' : 'text-white' }}">
                        @if($isCorrection)
                            <div class="d-flex justify-content-between">
                                <h5 class="mb-0">{{ __('ELO Correction') }}</h5>
                                <small>{{ \Carbon\Carbon::createFromTimestampMs($game->creation)->format('d-m-Y H:i') }}</small>
                            </div>
                            <p class="mt-2">
                                {{ __('Adjustment') }}:
                                <strong class="{{ $game->participants[0]->ratingadjustment > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $game->participants[0]->ratingadjustment > 0 ? '+' : '' }}{{ $game->participants[0]->ratingadjustment }}
                                </strong>
                            </p>
                        @else
                            <div class="row">
                                <div class="col-md-2 col-sm-4">
                                    <strong>{{ __('Datetime') }}:</strong><br>
                                    {{ \Carbon\Carbon::createFromTimestampMs($game->creation)->format('d-m-Y H:i') }}
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <strong>{{ __('Score') }}:</strong><br>
                                    {{ $participant?->gamescore ?? 'N/A' }}
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <strong>{{ __('ELO') }}:</strong><br>
                                    <span class="{{ $participant && $participant->ratingadjustment > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $participant?->ratingadjustment > 0 ? '+' : '' }}{{ $participant?->ratingadjustment ?? 'N/A' }}
                                    </span>
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <strong>{{ __('Duration') }}:</strong><br>
                                    {{ \Carbon\Carbon::createFromTimestampMs($game->duration)->format('i:s') }}
                                </div>
                                <div class="col-md-2 col-sm-4">
                                    <strong>{{ __('Ranked') }}:</strong><br>
                                    {!! $game->ranked ? '<span class="badge text-bg-warning">Yes</span>' : '<span class="badge text-bg-secondary">No</span>' !!}
                                </div>
                                <div class="col-md-2 col-sm-4 d-flex align-items-start justify-content-end gap-2 mt-2 mt-md-0">
                                    <a href="{{ route('matches.show', ['match' => $game->id]) }}" class="btn btn-success btn-sm">{{ __('View') }}</a>
                                    <button class="btn btn-outline-dark btn-sm" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#matchDetails{{ $game->id }}"
                                            aria-expanded="false"
                                            aria-controls="matchDetails{{ $game->id }}">
                                        {{ __('Summary') }}
                                    </button>
                                </div>
                            </div>

                            {{-- Samenvatting --}}
                            <div class="collapse mt-3" id="matchDetails{{ $game->id }}">
                                <div class="card white-matches p-3">
                                    <div class="row">
                                        @foreach($game->teams as $team)
                                            @php
                                                $teamNames = ['Red Team', 'Blue Team', 'Yellow Team', 'Green Team'];
                                                $teamImages = ['RedBouncer.png', 'BlueBouncer.png', 'YellowBouncer.png', 'GreenBouncer.png'];
                                                $name = $teamNames[$team->teamid] ?? 'Team';
                                                $img = $teamImages[$team->teamid] ?? '';
                                            @endphp

                                            <div class="col-md-6 mb-3">
                                                <div class="team-section h-100">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ asset('assets/images/' . $img) }}" class="img-fluid" style="max-height: 30px;">
                                                            <h6 class="m-0 ms-2">{{ $name }}</h6>
                                                            @if($team->win)
                                                                <span class="badge bg-success ms-2">Winner</span>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <span class="badge bg-black">Score: {{ $team->score }}</span>
                                                        </div>
                                                    </div>

                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-borderless table-striped mb-0">
                                                            <thead>
                                                            <tr>
                                                                <th>Player</th>
                                                                <th class="text-center">Game Score</th>
                                                                <th class="text-center">ELO</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($team->participants as $participant)
                                                                <tr>
                                                                    <td>{{ $participant->player->name }}</td>
                                                                    <td class="text-center">{{ $participant->gamescore }}</td>
                                                                    <td class="text-center">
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
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        <div class="d-flex justify-content-center mt-3">
            {{ $games->links(data: ['scrollTo' => '#recent-matches']) }}
        </div>
    </div>
</div>
