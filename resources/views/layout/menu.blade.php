<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">
            <img src="./assets/layout/bbclean.gif" alt="Battleball: Rebound">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
            <ul class="navbar-nav mb-5 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="/">{{ __('Home') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/matches">{{ __('Recent Matches') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/leaderboards">{{ __('Leaderboards') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/news">{{ __('News') }}</a>
                </li>
                @php
                    $categories = \App\Models\Page::select('category')->distinct()->get();
                @endphp
                @foreach($categories as $category)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ ucwords($category->category) }}
                        </a>
                        <ul class="dropdown-menu">
                            @if($category->category == 'battleball')
                                <li><a class="dropdown-item" href="/how-to-play">{{ __('How To Play') }}</a></li>
                                <li><a class="dropdown-item" href="/arenas">{{ __('Arenas') }}</a></li>
                            @endif
                            @if($category->category == 'website')
                                <li><a class="dropdown-item" href="/about">{{ __('About & Team') }}</a></li>
                                <li><a class="dropdown-item" href="https://discord.gg/fKvMmDmd" target="_blank">{{ __('Join Discord') }}</a></li>
                            @endif
                            @if($category->category == 'habbo')
                                <li><a class="dropdown-item" href="/player-search">{{ __('Habbo Info') }}</a></li>
                                <li><a class="dropdown-item" href="/badges">{{ __('Badges') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endforeach
                <!-- Hotel Switcher -->
                @php
                    $hotels = [
                        '.COM' => 'https://battleballrebound.com',
                        '.ES' => 'https://es.battleballrebound.com',
                        '.COM.BR' => 'https://br.battleballrebound.com',
                    ];

                    $currentHost = request()->getHost();
                    $currentHotel = collect($hotels)->filter(function ($url) use ($currentHost) {
                        return parse_url($url, PHP_URL_HOST) === $currentHost;
                    })->keys()->first() ?? 'Global';
                @endphp

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="hotelDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="assets/images/hotel.gif" style="max-height: 20px;"> {{ $currentHotel }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="hotelDropdown">
                        @foreach($hotels as $hotel => $url)
                            @if(parse_url($url, PHP_URL_HOST) !== $currentHost)
                                <li><a class="dropdown-item" href="{{ $url }}">{{ $hotel }}</a></li>
                            @endif
                        @endforeach
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
