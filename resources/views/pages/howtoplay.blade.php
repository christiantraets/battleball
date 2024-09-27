@extends('layout.app')

@section('title','How To Play')

@section('content')

    <div class="row pt-3">
        <div class="col-lg-12 mb-3">
            <div class="card yellow">
                <div class="card-body">
                    <h3 class="card-title">How To Play</h3>
                    <p class="card-text">
                        <h5><img style="float: right;" class="img-fluid" src="assets/images/bb-lobby.gif" alt="" width="500" />Lobbies</h5>
                        <p>To start playing Battle Ball: Rebound, you first need to join a game lobby. There are two types of lobbies:</p>
                        <ul>
                            <li><strong>Casual Lobby</strong>: In the casual lobby, you can play games for free. However, these games don&rsquo;t contribute to your score or affect the leaderboard. This is an ideal place to practice without risking any points. If you're just looking to enjoy the game without aiming for rewards, the casual lobby is the perfect choice.<br/><br/></li>
                            <li><strong>Ranked Lobby</strong>: For competitive players, the ranked lobbies provide an opportunity to climb the leaderboard. To participate, you'll need to use tickets, but in return, you can earn points that impact your rank. The highest-ranking players can win prizes such as badges and Metal Dragons in tournaments. Multiple ranked lobbies are available, and you can only join a ranked game that matches your current rank.</li>
                        </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3 d-flex">
            <div class="card yellow flex-fill">
                <div class="card-body">
                    <h5>Game Tickets</h5>
                    <p>To join a ranked game, you need one Ticket per match. These are the same tickets used in other Habbo games like Wobble Squabble and Lido Diving. You can purchase tickets by clicking the Ticket Machine or the &ldquo;Buy Tickets&rdquo; button in any lobby. Ticket bundles include 5 Tickets for 2 Credits or 17 Tickets for 5 Credits. You can check your available Tickets in your Habbo Purse. Some Habbo Club bundles also include Tickets, so you may already have enough to get started!</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3 d-flex">
            <div class="card yellow flex-fill">
                <div class="card-body">
                    <h5>Creating a Game</h5>
                    <p>To host your own game, click the &ldquo;Create Game&rdquo; button on the left side of the screen. From there, you can choose the arena, select power-ups, and decide whether you want to play with two, three, or four teams.</p>
                    <p>Each game can have up to 12 players. With two teams, there can be a maximum of 6 players per team. For three teams, each team can have up to 4 players, and for four teams, each team can have up to 3 players.</p>
                    <p>Once your game is set up, you can open it for others to join. If you need to remove a player, click the trash can next to their name; this will prevent them from rejoining the game. When you&rsquo;re ready to start, simply click &ldquo;Start Game&rdquo; to enter the arena.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3 d-flex">
            <div class="card yellow flex-fill">
                <div class="card-body">
                    <h5>Joining a Game</h5>
                    <p>To join an existing game, use the menu on the left side of the screen to browse available matches. Once in a game, you can see the other players, the arena, and available power-ups. To participate, click &ldquo;Join Team.&rdquo; You can also choose to spectate ongoing games or view results through this menu.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3 d-flex">
            <div class="card yellow flex-fill">
                <div class="card-body">
                    <h5>Playing the Game</h5>
                    <p>When the game begins, your objective is to bounce across tiles and change them to your team&rsquo;s color. After jumping on a tile three times, it becomes locked and can no longer be stolen by other teams. Standing still on a tile for 11 seconds will also lock it. This can be useful when securing important tiles or when dealing with inactive players. The only way to steal locked tiles is by using power-ups.</p>
                    <p>The goal is to score as many points as possible by coloring and locking tiles. You can earn extra points by stealing tiles from opponents or by cooperating with your teammates to lock tiles together. Teams that work together to lock tiles will score more points than individuals. At the end of the game, the team with the most points wins!</p>
                    <p>Start bouncing and see if you can lead your team to victory!</p>
                </div>
            </div>
        </div>
    </div>
@endsection
