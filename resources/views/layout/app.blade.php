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
    <meta name="description" content="Battleball:Rebound is a Habbo Hotel Origins fansite about Battleball and to check match history.">

    <meta property="og:title" content="Battleball:Rebound">
    <meta property="og:description" content="Battleball:Rebound is a Habbo Hotel Origins fansite about Battleball and to check match history.">
    <meta property="og:image" content="https://battleballrebound.com/assets/images/battleballrebound.png">
    <meta property="og:url" content="https://battleballrebound.com">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Battleball:Rebound">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@battleballrebound">
    <meta name="twitter:creator" content="@battleballrebound">
    <meta name="twitter:title" content="Battleball:Rebound">
    <meta name="twitter:description" content="Battleball:Rebound is a Habbo Hotel Origins fansite about Battleball and to check match history.">
    <meta name="twitter:image" content="https://battleballrebound.com/assets/images/battleballrebound.png">
    <meta name="twitter:url" content="https://battleballrebound.com">

    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="css/custom.css" rel="stylesheet"  type="text/css">

    @livewireStyles
</head>
<body>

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
        <div class="col-md-12 mb-3">
            <div class="card red">
                <div class="card-body text-center">
                    <p class="card-text">For the website and for like-minded battleballers I have set up a Discord: <a class="text-white" target="_blank" href="https://discord.gg/fKvMmDmd">click here</a></p>
                </div>
            </div>
        </div>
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
                        <p class="card-text">No Habbo found or Habbo-profile is hidden.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @yield('content')

    <footer class="p-3 mt-3 mb-3 text-body-secondary border-top">
        <p>&copy; {{ date('Y') }} Battleballrebound.com - All rights reserved / Battleballrebound.com is not affiliated with, endorsed, sponsored, or specifically approved by Sulake Oy or its Affiliates. Battleballrebound.com may use the trademarks and other intellectual property of Habbo, which is permitted under Habbo Fan Site Policy.</p>
    </footer>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
@livewireScripts
@stack('scripts')
</body>
</html>
