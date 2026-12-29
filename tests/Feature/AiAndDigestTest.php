<?php

namespace Tests\Feature;

use App\Mail\WeeklyDigest;
use App\Models\User;
use App\Services\Claude;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class AiAndDigestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['lastfm.api_key' => 'test-key', 'ai.api_key' => 'test-key', 'ai.daily_limit' => 20]);
        config(['inertia.ssr.enabled' => false]);
        Http::preventStrayRequests();
        Http::fake(function (Request $request) {
            parse_str(parse_url($request->url(), PHP_URL_QUERY), $query);

            return Http::response(match ($query['method']) {
                'artist.getInfo' => $query['artist'] === 'Invented Band'
                    ? ['error' => 6, 'message' => 'The artist you supplied could not be found']
                    : ['artist' => ['name' => $query['artist'], 'url' => 'https://last.fm/x']],
                'artist.getSimilar' => ['similarartists' => ['artist' => [['name' => 'New Band', 'match' => '0.5']]]],
                'user.getTopTracks' => ['toptracks' => ['track' => [['name' => 'Hit', 'artist' => ['name' => 'Current Act']]]]],
                'track.getSimilar' => ['similartracks' => ['track' => [
                    ['name' => 'Deep Cut', 'artist' => ['name' => 'New Band']],
                    ['name' => 'Other Hit', 'artist' => ['name' => 'Current Act']],
                ]]],
                'user.getRecentTracks' => ['recenttracks' => ['track' => [
                    ['artist' => ['#text' => 'New Band'], 'date' => ['uts' => (string) (now()->timestamp + 60)]],
                ]]],
                default => ['topartists' => ['artist' => [['name' => 'Current Act', 'playcount' => '10']]]],
            });
        });
    }

    private function listener(array $attributes = []): User
    {
        return User::factory()->create(['lastfm_username' => 'listener', ...$attributes]);
    }

    private function claudeReplies(): void
    {
        $this->mock(Claude::class, fn (MockInterface $mock) => $mock->shouldReceive('json')->once()->andReturn([
            'artists' => [
                ['name' => 'Fresh Act', 'reason' => 'Fits.', 'start_with' => 'Song'],
                ['name' => 'Invented Band', 'reason' => 'Fits.', 'start_with' => 'Song'],
                ['name' => 'Current Act', 'reason' => 'Fits.', 'start_with' => 'Song'],
            ],
        ]));
    }

    public function test_ai_suggestions_drop_invented_and_already_known_artists(): void
    {
        $this->claudeReplies();

        $this->actingAs($this->listener())->post('/ask', ['prompt' => 'something calm'])
            ->assertInertia(fn (Assert $page) => $page
                ->component('Ask/Index')
                ->has('suggestions', 1)
                ->where('suggestions.0.name', 'Fresh Act'));
    }

    public function test_ai_requests_are_limited_per_day(): void
    {
        config(['ai.daily_limit' => 1]);
        $this->claudeReplies(); // once(): the second request must not reach Claude
        $this->actingAs($this->listener());

        $this->post('/ask', ['prompt' => 'one']);
        $this->post('/ask', ['prompt' => 'two'])
            ->assertInertia(fn (Assert $page) => $page->where('suggestions', null)->whereNot('error', null));
    }

    public function test_an_ai_failure_shows_a_message(): void
    {
        $this->mock(Claude::class, fn (MockInterface $mock) => $mock->shouldReceive('json')->andThrow(new RuntimeException('down')));

        $this->actingAs($this->listener())->post('/ask/profile')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('profile', null)->whereNot('error', null));
    }

    public function test_discover_includes_songs_by_unfamiliar_artists(): void
    {
        $this->actingAs($this->listener())->get('/discover')->assertInertia(fn (Assert $page) => $page
            ->has('results.tracks', 1)
            ->where('results.tracks.0.name', 'Deep Cut'));
    }

    public function test_insights_keep_a_reading_for_your_own_account_only(): void
    {
        $user = $this->listener();

        $this->actingAs($user)->get('/insights');
        $this->get('/insights?username=someone-else');
        $this->get('/insights');

        $this->assertSame(1, $user->insightSnapshots()->count());
    }

    public function test_playing_a_saved_artist_ticks_it_off_unless_unticked_by_hand(): void
    {
        $user = $this->listener();
        $artist = $user->savedArtists()->create(['name' => 'New Band']);

        $this->actingAs($user)->get('/listen-list')->assertOk();
        $this->assertNotNull($artist->fresh()->listened_at);

        $this->patch("/listen-list/{$artist->id}", ['listened' => false]);
        $this->get('/listen-list');
        $this->assertNull($artist->fresh()->listened_at);
    }

    public function test_weekly_digest_goes_to_subscribers_only(): void
    {
        Mail::fake();
        $subscriber = $this->listener(['weekly_digest' => true]);
        $this->listener();

        $this->artisan('digest:send')->assertSuccessful();

        Mail::assertSent(WeeklyDigest::class, 1);
        Mail::assertSent(WeeklyDigest::class, fn (WeeklyDigest $mail) => $mail->hasTo($subscriber->email)
            && str_contains($mail->render(), 'New Band'));
    }
}
