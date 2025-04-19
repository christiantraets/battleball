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

    {{-- Meldtekst indien actief aan het verwerken --}}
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

    <div class="table-container position-relative"
         @if ($autoPollAfterRefresh)
             wire:poll.15s="resetAutoPoll"
        @endif
    >
        <!-- Grijze overlay tijdens het laden -->
        <div wire:loading.class="loading-overlay-active" class="loading-overlay">
            <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
        </div>

        <!-- Tabelinhoud -->
        <div>
            @if($games->isEmpty())
                <div class="alert alert-warning">{{ __('No results (yet)') }}</div>
            @else
                <table class="table table-responsive table-borderless table-striped">
                    <thead>
                    <tr>
                        <th>{{ __('Datetime') }}</th>
                        <th>{{ __('Personal Score') }}</th>
                        <th>{{ __('ELO Adjustment') }}</th>
                        <th>{{ __('Duration') }}</th>
                        <th>{{ __('Ranked') }}</th>
                        <th>{{ __('Action') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($games as $game)
                        @php
                            $participant = $game->participants->where('player_id', $playerId)->first();
                        @endphp
                        <tr @if(isset($game->is_correction)) style="background-color: #f9f9f9;" @endif>
                            <td>{{ \Carbon\Carbon::createFromTimestampMs($game->creation)->format('d-m-Y H:i') }}</td>
                            <td>{{ $participant ? $participant->gamescore : 'N/A' }}</td>
                            <td>{{ $participant ? $participant->ratingadjustment : 'N/A' }}</td>
                            <td>
                                @if(isset($game->is_correction))
                                    {{-- Correction: geen tijdsduur --}}
                                @else
                                    {{ \Carbon\Carbon::createFromTimestampMs($game->duration)->format('i:s') }}
                                @endif
                            </td>
                            <td>
                                @if(isset($game->is_correction))
                                    <span class="badge text-bg-primary">Correction</span>
                                @else
                                    {!! $game->ranked ? '<span class="badge text-bg-warning">Yes</span>' : '<span class="badge text-bg-secondary">No</span>' !!}
                                @endif
                            </td>
                            <td>
                                @if(isset($game->is_correction))
                                    {{-- Geen actie --}}
                                @else
                                    <a href="{{ route('matches.show', ['match' => $game->id]) }}" class="btn btn-success">{{ __('View') }}</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                {{ $games->links(data: ['scrollTo' => '#recent-matches']) }}
            @endif
        </div>
    </div>
</div>
