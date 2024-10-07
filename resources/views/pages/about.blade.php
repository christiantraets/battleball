@extends('layout.app')

@section('title','About')

@section('content')

    <div class="row pt-3">
        <div class="col-lg-12 mb-3">
            <div class="card yellow">
                <div class="card-body">
                    <h2>About Battleball Rebound</h2>
                    <p>Battleball Rebound is a fan site created to revive the excitement of the classic Habbo Battleball game. Our mission is to provide a space for fans—both old and new—to reconnect with the game they love, relive the nostalgia, and build a thriving community around Battleball.</p>

                    <h3>Our Features</h3>
                    <ul>
                        <li><strong>Match Scores:</strong> Dive into the details of past matches and explore the scores to see how players performed.</li>
                        <li><strong>Leaderboards:</strong> Track the top players through our tournament leaderboards and see how you stack up in the casual leaderboard.</li>
                        <li><strong>Community Hub:</strong> Join our community to share strategies, relive old memories, and participate in upcoming events.</li>
                    </ul>

                    <h3>Our Mission</h3>
                    <p>We want to recreate the classic Battleball experience while introducing new opportunities for competitive play and community engagement. Whether you're an original player looking to relive old memories or a new player wanting to experience the game for the first time, Battleball Rebound is the perfect place to join the action.</p>

                    <h3>Get Involved!</h3>
                    <p>Be part of the action and connect with fellow Battleball enthusiasts. Visit our <a href="https://discord.gg/fKvMmDmd" target="_blank">Discord channel</a> for the latest updates, to meet other players, and to join our upcoming events!</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-lg-6 mb-3 d-flex">
            <div class="card blue text-white flex-fill">
                <div class="card-body">
                    <h3>Meet the Team</h3>
                    <div class="row text-center">
                        <div class="col-md-6 mb-4">
                            <img src="https://habboden.com/habbo-imaging/ICE..Skater?action=wav&crr=0&gesture=sml" alt="ICE..Skater" class="img-fluid rounded-circle" style="height: 220px; width: auto">
                            <h4 class="mt-3">ICE..Skater</h4>
                            <p>Founder & Developer</p>
                        </div>
{{--                        <div class="col-md-6 mb-4">--}}
{{--                            <img src="path/to/image2.jpg" alt="Team Member 2" class="img-fluid rounded-circle" style="width: 150px;">--}}
{{--                            <h4 class="mt-3">Jane Smith</h4>--}}
{{--                            <p>Community Manager</p>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3 d-flex">
            <div class="card blue text-white flex-fill">
                <div class="card-body">
                    <h3>Contribute</h3>
                    <p>Battleball Rebound is a community-driven project, and we appreciate all the help we can get! If you would like to contribute, you can contact ICE..Skater via Habbo or Discord.</p>
                    <h3 class="mt-5">Special Thanks</h3>
                    <p>We'd like to thank everyone who has contributed to this project, including developers, community members, and resource providers. Many assets have been sourced from open communities and talented individuals who share our passion for Habbo (Battleball).</p>
                    <p>Thanks to: <a href="https://origins.habbo.com">Habbo Hotel Origins (API)</a> - <a href="https://originswiki.com">Originswiki.com</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection
