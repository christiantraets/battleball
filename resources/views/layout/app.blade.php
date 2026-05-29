<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <base href="/">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Battleball:Rebound">
    <meta name="theme-color" content="#e69e0e">

    <title>
        @hasSection('title')
            @yield('title')
        @else
            Welcome
        @endif
        - Battleball:Rebound
    </title>
    <meta name="description" content="@yield('description', 'Battleball:Rebound is a Habbo Hotel Origins fansite about Battleball and to check match history.')">

    <!-- Open Graph (Facebook) -->
    <meta property="og:title" content="@yield('title', 'Battleball:Rebound')">
    <meta property="og:description" content="@yield('description', 'Battleball:Rebound is a Habbo Hotel Origins fansite about Battleball and to check match history.')">
    <meta property="og:image" content="@yield('meta_image', 'assets/images/battleballrebound.png')">
    <meta property="og:url" content="@yield('meta_url', url('/'))">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Battleball:Rebound">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('meta_title', 'Battleball:Rebound')">
    <meta name="twitter:description" content="@yield('meta_description', 'Battleball:Rebound is a Habbo Hotel Origins fansite about Battleball and to check match history.')">
    <meta name="twitter:image" content="@yield('meta_image', asset('assets/images/battleballrebound.png'))">
    <meta name="twitter:url" content="@yield('meta_url', url('/'))">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/favicon.png">
    <link rel="manifest" href="site.webmanifest">

    <!-- Preload belangrijke resources -->
    <link rel="preload" href="css/bootstrap.min.css" as="style">
    <link rel="preload" href="css/custom.css" as="style">
    <link rel="preload" href="js/bootstrap.bundle.min.js" as="script">

    <!-- Stylesheets -->
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="css/custom.css" rel="stylesheet" type="text/css">

    <script
        src="https://app.rybbit.io/api/script.js"
        data-site-id="9c8b4e5ae2f1"
        defer
    ></script>

    @livewireStyles
</head>
<body id="body" class="">

<div class="container-fluid container-md pt-4">

@include('layout.menu')

    <div class="row pt-3">
{{--        <div class="col-md-12 mb-3">--}}
{{--            <div class="card red">--}}
{{--                <div class="card-body text-center">--}}
{{--                    <p class="card-text">We're still working on the website, and data collection is ongoing. Some information may be incomplete.</p>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
        @php
            $host = request()->getHost();
        @endphp

        @if (Str::startsWith($host, 'es.') || Str::startsWith($host, 'br.'))
            <div class="col-md-12 mb-3">
                <div class="card red">
                    <div class="card-body text-center">
                        <p class="card-text">
                            Want to help translate the website? Join us on our <a href="https://discord.gg/kaJhbEM26g" target="_blank" rel="noopener noreferrer" class="text-white text-decoration-underline">Discord server</a> and contribute!
                        </p>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-md-12">
            <div class="card yellow">
                <div class="card-body">
                    <div class="form-floating">
                        <form action="{{ route('player.store') }}" method="POST">
                            @csrf
                            <div class="input-group mb-1">
                                <input required name="name" type="text" class="form-control form-control-lg w-50 required" placeholder="{{ __('Enter your Habboname and find your matches') }}">
{{--                                <select name="hotel" class="form-control form-control-lg">--}}
{{--                                    <option value=".com">.COM</option>--}}
{{--                                </select>--}}
                                <button type="submit" class="btn btn-success" id="button-addon2">{{ __('Search') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @if(session('error'))
            <div class="col-md-12 mt-3">
                <div class="card red">
                    <div class="card-body">
                        <p class="card-text">{{ __('No Habbo found or Habbo-profile is hidden.') }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @yield('content')

    <footer class="p-3 mt-3 mb-3 text-body-secondary border-top text-center small">
        <p class="mb-1">
            &copy; {{ date('Y') }} Battleballrebound.com - All rights reserved / Battleballrebound.com is not affiliated with, endorsed, sponsored, or specifically approved by Sulake Oy or its Affiliates. Battleballrebound.com may use the trademarks and other intellectual property of Habbo, which is permitted under Habbo Fan Site Policy. The leaderboard on this site is unofficial and may be incomplete.
        </p>
        <p class="mb-0">Made with ❤️ by <strong>ICE..Skater</strong> - Support on <a href="https://buymeacoffee.com/iceskater" target="_blank" rel="noopener noreferrer">Buy Me a Coffee</a> - Join us on <a href="{{ route('discord') }}" target="_blank" rel="noopener noreferrer">Discord</a>!</p>
    </footer>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/8481c67e01.js" crossorigin="anonymous"></script>
<script>
    document.getElementById('darkModeToggle').addEventListener('click', function(e) {
        e.preventDefault();

        document.body.classList.toggle('dark-mode');

        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            this.innerHTML = '☀️';
        } else {
            localStorage.setItem('theme', 'light');
            this.innerHTML = '🌙';
        }
    });

    // Bij laden juiste icoon zetten
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
        document.getElementById('darkModeToggle').innerHTML = '☀️';
    } else {
        document.getElementById('darkModeToggle').innerHTML = '🌙';
    }
</script>
@livewireScripts
@stack('scripts')
</body>
</html>
