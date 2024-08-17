<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <base href="/">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        @hasSection('title')
            @yield('title')
        @else
            Welcome
        @endif
        - Battleball:Rebound
    </title>
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="css/custom.css" rel="stylesheet"  type="text/css">

    @livewireStyles
</head>
<body>

<div class="container-fluid container-md pt-5">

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
                        <a class="nav-link active" aria-current="page" href="/">Home</a>
                    </li>
{{--                    <li class="nav-item">--}}
{{--                        <a class="nav-link" href="/matches">Matches</a>--}}
{{--                    </li>--}}
                    <li class="nav-item">
                        <a class="nav-link" href="/leaderboard">Leaderboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Information</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Updates</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card yellow">
                <div class="card-body">
                    <div class="form-floating">
                        <form action="{{ route('player.store') }}" method="POST">
                            @csrf
                            <div class="input-group mb-3">
                                <input name="name" type="text" class="form-control form-control-lg" placeholder="{{ __('Enter your Habboname and find your matches') }}">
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
                        <p class="card-text">No Habbo found or Habbo-profile is hidden.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @yield('content')

    <footer class="p-3 mt-4 text-body-secondary border-top">
        <p>&copy; {{ date('Y') }} Battleballrebound.com - All rights reserved / Battleballrebound.com is not affiliated with, endorsed, sponsored, or specifically approved by Sulake Oy or its Affiliates. Battleballrebound.com may use the trademarks and other intellectual property of Habbo, which is permitted under Habbo Fan Site Policy.</p>
    </footer>
</div>

<script src="js/bootstrap.bundle.min.js"></script>

@livewireScripts
</body>
</html>
