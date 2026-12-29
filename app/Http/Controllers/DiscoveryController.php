<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithLastfm;
use App\Services\Recommender;
use App\Services\Trends;
use Closure;
use Illuminate\Http\Request;
use Inertia\Response;
use Throwable;

class DiscoveryController extends Controller
{
    use InteractsWithLastfm;

    public function discover(Request $request, Recommender $recommender): Response
    {
        return $this->page($request, 'Discover/Index', 'results', ['artists' => [], 'tracks' => []], fn (string $username) => [
            'artists' => $recommender->discover($username),
            'tracks' => $recommender->discoverTracks($username),
        ]);
    }

    public function insights(Request $request, Recommender $recommender, Trends $trends): Response
    {
        $user = $request->user();

        $response = $this->page($request, 'Insights/Index', 'insights', null, function (string $username) use ($recommender, $trends, $user) {
            $insights = $recommender->insights($username);

            // Looking up someone else must not end up in your own trend.
            if ($insights !== null && $username === $user->lastfm_username) {
                $trends->record($user, $insights);
            }

            return $insights;
        });

        return $response->with('trend', $this->username($request) === $user->lastfm_username ? $trends->weekly($user) : []);
    }

    private function page(Request $request, string $component, string $prop, mixed $empty, Closure $load): Response
    {
        $username = $this->username($request);

        $props = [
            'username' => $username,
            $prop => $empty,
            'savedNames' => $request->user()->savedArtists()->pluck('name'),
            'error' => null,
        ];

        if (blank(config('lastfm.api_key'))) {
            $props['error'] = 'Set LASTFM_API_KEY in your .env file to fetch data.';
        } elseif ($username !== '') {
            try {
                $props[$prop] = $load($username);
            } catch (Throwable $exception) {
                report($exception);
                $props['error'] = 'Unable to read this listening history from Last.fm right now.';
            }
        }

        return inertia($component, $props);
    }
}
