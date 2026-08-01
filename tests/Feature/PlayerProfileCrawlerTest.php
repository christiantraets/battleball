<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Player;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PlayerProfileCrawlerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $storagePath = sys_get_temp_dir().'/battleball-testing-storage';
        $this->app->useStoragePath($storagePath);

        foreach (['framework/cache', 'framework/views', 'logs'] as $directory) {
            if (! is_dir("{$storagePath}/{$directory}")) {
                mkdir("{$storagePath}/{$directory}", 0777, true);
            }
        }

        config()->set('logging.default', 'null');
    }

    public function test_crawler_can_view_existing_player_without_habbo_api_refresh(): void
    {
        $player = $this->createPlayer();

        Http::fake();

        $this->withHeader('User-Agent', 'Googlebot/2.1')
            ->get(route('player.show', ['name' => $player->name]))
            ->assertOk();

        Http::assertNothingSent();
    }

    public function test_crawler_does_not_trigger_habbo_api_lookup_for_unknown_player(): void
    {
        Http::fake();

        $this->withHeader('User-Agent', 'Googlebot/2.1')
            ->get(route('player.show', ['name' => 'UnknownPlayer']))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    public function test_shapbot_does_not_trigger_habbo_api_lookup_for_unknown_player(): void
    {
        Http::fake();

        $this->withHeader('User-Agent', 'ShapBot/1.0')
            ->get(route('player.show', ['name' => 'UnknownPlayer']))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    public function test_normal_visitor_does_not_refresh_recently_fetched_existing_player(): void
    {
        $player = $this->createPlayer(['profile_fetched_at' => now()]);

        Http::fake();

        $this->withHeader('User-Agent', 'Mozilla/5.0')
            ->get(route('player.show', ['name' => $player->name]))
            ->assertOk();

        Http::assertNothingSent();
    }

    public function test_normal_visitor_can_trigger_habbo_api_refresh_for_stale_existing_player(): void
    {
        $player = $this->createPlayer(['profile_fetched_at' => now()->subHours(2)]);

        Http::fake([
            '*' => Http::response([
                'name' => $player->name,
                'uniqueId' => $player->habboId,
                'figureString' => $player->figureString,
                'bouncerPlayerId' => $player->bouncerPlayerId,
                'lastAccessTime' => now()->toIso8601String(),
                'memberSince' => now()->subYear()->toIso8601String(),
                'selectedBadges' => [],
            ], 200),
        ]);

        $this->withHeader('User-Agent', 'Mozilla/5.0')
            ->get(route('player.show', ['name' => $player->name]))
            ->assertOk();

        Http::assertSentCount(1);
        $this->assertNotNull($player->fresh()->profile_fetched_at);
    }

    public function test_normal_visitor_can_trigger_habbo_api_refresh_when_profile_fetch_time_is_empty(): void
    {
        $player = $this->createPlayer(['profile_fetched_at' => null]);

        Http::fake([
            '*' => Http::response([
                'name' => $player->name,
                'uniqueId' => $player->habboId,
                'figureString' => $player->figureString,
                'bouncerPlayerId' => $player->bouncerPlayerId,
                'lastAccessTime' => now()->toIso8601String(),
                'memberSince' => now()->subYear()->toIso8601String(),
                'selectedBadges' => [],
            ], 200),
        ]);

        $this->withHeader('User-Agent', 'Mozilla/5.0')
            ->get(route('player.show', ['name' => $player->name]))
            ->assertOk();

        Http::assertSentCount(1);
        $this->assertNotNull($player->fresh()->profile_fetched_at);
    }

    private function createPlayer(array $overrides = []): Player
    {
        $hotel = Hotel::forceCreate([
            'name' => '.com',
            'domain' => 'habbo.com',
        ]);

        return Player::forceCreate(array_merge([
            'name' => 'ICE..Skater',
            'habboId' => 'hhus-123',
            'bouncerPlayerId' => 'bouncer-123',
            'figureString' => 'hr-100',
            'lastAccessTime' => now(),
            'memberSince' => now()->subYear(),
            'hotel_id' => $hotel->id,
        ], $overrides));
    }
}
