<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DiscoveryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['lastfm.api_key' => 'test-key', 'lastfm.default_username' => null]);
        config(['inertia.ssr.enabled' => false]);
        Http::preventStrayRequests();
    }

    private function fakeLastfm(): void
    {
        Http::fake(function (Request $request) {
            parse_str(parse_url($request->url(), PHP_URL_QUERY), $query);

            if ($query['method'] === 'artist.getSimilar') {
                return Http::response(['similarartists' => ['artist' => [
                    ['name' => 'Old Favourite', 'match' => '0.9'],
                    ['name' => 'New Band', 'match' => '0.5'],
                ]]]);
            }

            $artists = $query['period'] === 'overall'
                ? [['name' => 'Current Act', 'playcount' => '75'], ['name' => 'Old Favourite', 'playcount' => '25']]
                : [['name' => 'Current Act', 'playcount' => '10']];

            return Http::response(['topartists' => ['artist' => $artists]]);
        });
    }

    private function listener(): User
    {
        return User::factory()->create(['lastfm_username' => 'listener']);
    }

    public function test_discover_suggests_only_unfamiliar_artists_and_says_why(): void
    {
        $this->fakeLastfm();

        $this->actingAs($this->listener())->get('/discover')->assertInertia(fn (Assert $page) => $page
            ->component('Discover/Index')
            ->has('results.artists', 1)
            ->where('results.artists.0.name', 'New Band')
            ->where('results.artists.0.because', ['Current Act']));
    }

    public function test_insights_report_repetition_and_forgotten_favourites(): void
    {
        $this->fakeLastfm();

        $this->actingAs($this->listener())->get('/insights')->assertInertia(fn (Assert $page) => $page
            ->component('Insights/Index')
            ->where('insights.topTenShare', 100)
            ->where('insights.explorationShare', 0)
            ->where('insights.forgotten.0.name', 'Old Favourite'));
    }

    public function test_lastfm_errors_are_shown_not_thrown(): void
    {
        Http::fake(['*' => Http::response(['error' => 6, 'message' => 'User not found'])]);

        $this->actingAs($this->listener())->get('/discover')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->whereNot('error', null));
    }

    public function test_lastfm_username_can_be_saved_on_the_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'lastfm_username' => 'listener',
        ])->assertSessionHasNoErrors();

        $this->assertSame('listener', $user->fresh()->lastfm_username);
    }

    public function test_artists_can_be_saved_ticked_off_and_removed(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/listen-list', ['name' => 'New Band']);
        $this->post('/listen-list', ['name' => 'New Band']);
        $this->assertSame(1, $user->savedArtists()->count());

        $id = $user->savedArtists()->value('id');

        $this->patch("/listen-list/{$id}", ['listened' => true]);
        $this->assertNotNull($user->savedArtists()->first()->listened_at);

        $this->delete("/listen-list/{$id}");
        $this->assertSame(0, $user->savedArtists()->count());
    }

    public function test_users_cannot_touch_each_others_lists(): void
    {
        $artist = User::factory()->create()->savedArtists()->create(['name' => 'Private']);

        $this->actingAs(User::factory()->create())
            ->delete("/listen-list/{$artist->id}")
            ->assertNotFound();

        $this->assertModelExists($artist);
    }

    public function test_unsafe_links_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/listen-list', ['name' => 'Band', 'url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('url');
    }
}
