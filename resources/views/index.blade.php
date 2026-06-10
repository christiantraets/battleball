@extends('layout.app')

@section('content')
    <style>
        .goob-tribute-splash {
            position: fixed;
            inset: 0;
            z-index: 1080;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
            background: #0b8f4b;
            color: #ffffff;
            text-align: center;
        }

        .goob-tribute-splash.is-hidden {
            display: none;
        }

        .goob-tribute-splash__content {
            width: min(920px, 100%);
        }

        .goob-tribute-splash__eyebrow {
            margin-bottom: 18px;
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .goob-tribute-splash h1 {
            margin-bottom: 24px;
            font-size: 3rem;
            font-weight: 900;
            line-height: 0.98;
        }

        .goob-tribute-splash__message {
            max-width: 760px;
            margin: 0 auto 36px;
            font-size: 1.25rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .goob-tribute-splash__button {
            border: 2px solid rgba(255, 255, 255, 0.85);
            border-radius: 8px;
            padding: 14px 24px;
            background: #ffffff;
            color: #087f3f;
            font-size: 1rem;
            font-weight: 800;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.18);
        }

        .goob-tribute-splash__button:hover,
        .goob-tribute-splash__button:focus {
            background: #eafff3;
            color: #075f36;
        }

        @media (min-width: 768px) {
            .goob-tribute-splash {
                padding: 56px;
            }

            .goob-tribute-splash__eyebrow {
                font-size: 1.25rem;
            }

            .goob-tribute-splash h1 {
                font-size: 5.5rem;
            }

            .goob-tribute-splash__message {
                font-size: 1.75rem;
            }
        }

        @media (min-width: 1200px) {
            .goob-tribute-splash h1 {
                font-size: 7rem;
            }
        }
    </style>

    <div class="goob-tribute-splash" data-goob-tribute-splash>
        <div class="goob-tribute-splash__content">
            <p class="goob-tribute-splash__eyebrow">A heartfelt thank you</p>
            <h1>Goob, thank you.</h1>
            <p class="goob-tribute-splash__message">
                Your dedication, energy, and contributions have made a lasting impact on the game and the community.
                We are grateful for the time, care, passion, and creations you have shared with everyone.
            </p>
            <button class="goob-tribute-splash__button" type="button" data-goob-tribute-continue>
                Continue to the website
            </button>
        </div>
    </div>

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

@push('scripts')
    <script>
        const goobTributeSplash = document.querySelector('[data-goob-tribute-splash]');
        const goobTributeContinue = document.querySelector('[data-goob-tribute-continue]');
        const goobTributeStorageKey = 'goobTributeSplashSeen';

        if (goobTributeSplash && sessionStorage.getItem(goobTributeStorageKey) === 'true') {
            goobTributeSplash.classList.add('is-hidden');
        }

        if (goobTributeSplash && goobTributeContinue) {
            goobTributeContinue.addEventListener('click', () => {
                sessionStorage.setItem(goobTributeStorageKey, 'true');
                goobTributeSplash.classList.add('is-hidden');
            });
        }
    </script>
@endpush
