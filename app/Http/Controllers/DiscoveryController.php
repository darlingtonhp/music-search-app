<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithLastfm;
use App\Services\Recommender;
use Closure;
use Illuminate\Http\Request;
use Inertia\Response;
use Throwable;

class DiscoveryController extends Controller
{
    use InteractsWithLastfm;

    public function discover(Request $request, Recommender $recommender): Response
    {
        return $this->page($request, 'Discover/Index', 'suggestions', [], fn (string $username) => $recommender->discover($username));
    }

    public function insights(Request $request, Recommender $recommender): Response
    {
        return $this->page($request, 'Insights/Index', 'insights', null, fn (string $username) => $recommender->insights($username));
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
