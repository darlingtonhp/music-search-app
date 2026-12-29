<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithLastfm;
use Illuminate\Http\Request;
use Throwable;

class AlbumController extends Controller
{
    use InteractsWithLastfm;

    public function index(Request $request)
    {
        $validated = $request->validate([
            'username' => ['nullable', 'string', 'max:100'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $username = $this->username($request);
        $limit = (int) ($validated['limit'] ?? 20);

        $props = [
            'filters' => [
                'username' => $username,
                'limit' => $limit,
            ],
            'albums' => [],
            'error' => null,
            'hasApiKey' => filled(config('lastfm.api_key')),
        ];

        if (! $props['hasApiKey']) {
            $props['error'] = 'Set LASTFM_API_KEY in your .env file to fetch data.';

            return inertia('Album/Index', $props);
        }

        if ($username === '') {
            return inertia('Album/Index', $props);
        }

        try {
            $props['albums'] = $this->normalizeAlbums(
                $this->lastfm()->userTopAlbums($username)->limit($limit)->get()
            );
        } catch (Throwable $exception) {
            report($exception);
            $props['error'] = 'Unable to fetch albums from Last.fm right now.';
        }

        return inertia('Album/Index', $props);
    }
}
