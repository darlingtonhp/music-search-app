<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithLastfm;
use Illuminate\Http\Request;
use Throwable;

class DashboardController extends Controller
{
    use InteractsWithLastfm;

    public function index(Request $request)
    {
        $validated = $request->validate([
            'username' => ['nullable', 'string', 'max:100'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $username = $this->username($request);
        $limit = (int) ($validated['limit'] ?? 10);

        $props = [
            'filters' => [
                'username' => $username,
                'limit' => $limit,
            ],
            'topTracks' => [],
            'topArtists' => [],
            'topAlbums' => [],
            'recentTracks' => [],
            'error' => null,
            'hasApiKey' => filled(config('lastfm.api_key')),
        ];

        if (! $props['hasApiKey']) {
            $props['error'] = 'Set LASTFM_API_KEY in your .env file to fetch data.';

            return inertia('Dashboard', $props);
        }

        if ($username === '') {
            return inertia('Dashboard', $props);
        }

        try {
            $props['topTracks'] = $this->normalizeTracks(
                $this->lastfm()->userTopTracks($username)->limit($limit)->get()
            );

            $props['topArtists'] = $this->normalizeArtists(
                $this->lastfm()->userTopArtists($username)->limit($limit)->get()
            );

            $props['topAlbums'] = $this->normalizeAlbums(
                $this->lastfm()->userTopAlbums($username)->limit($limit)->get()
            );

            $props['recentTracks'] = $this->normalizeRecentTracks(
                $this->lastfm()->userRecentTracks($username)->limit($limit)->get()
            );
        } catch (Throwable $exception) {
            report($exception);
            $props['error'] = 'Unable to fetch music data from Last.fm right now.';
        }

        return inertia('Dashboard', $props);
    }
}
