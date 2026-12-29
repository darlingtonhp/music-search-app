<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Cached access to the Last.fm methods behind the Discover and Insights pages.
 */
class ListeningHistory
{
    /**
     * @return array<int, array{name: string, playcount: int, url: ?string}>
     */
    public function topArtists(string $username, string $period, int $limit): array
    {
        $data = $this->call([
            'method' => 'user.getTopArtists',
            'user' => $username,
            'period' => $period,
            'limit' => $limit,
        ]);

        return collect(data_get($data, 'topartists.artist', []))
            ->map(fn (array $artist) => [
                'name' => (string) data_get($artist, 'name'),
                'playcount' => (int) data_get($artist, 'playcount', 0),
                'url' => data_get($artist, 'url'),
            ])
            ->filter(fn (array $artist) => $artist['name'] !== '')
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{name: string, match: float, url: ?string}>
     */
    public function similarArtists(string $artist, int $limit): array
    {
        $data = $this->call([
            'method' => 'artist.getSimilar',
            'artist' => $artist,
            'limit' => $limit,
        ]);

        return collect(data_get($data, 'similarartists.artist', []))
            ->map(fn (array $similar) => [
                'name' => (string) data_get($similar, 'name'),
                'match' => (float) data_get($similar, 'match', 0),
                'url' => data_get($similar, 'url'),
            ])
            ->filter(fn (array $similar) => $similar['name'] !== '')
            ->values()
            ->all();
    }

    private function call(array $query): array
    {
        return Cache::remember('lastfm:'.md5(json_encode($query)), now()->addHour(), function () use ($query) {
            $data = Http::timeout(15)
                ->get('https://ws.audioscrobbler.com/2.0/', $query + [
                    'api_key' => config('lastfm.api_key'),
                    'format' => 'json',
                ])
                ->throw()
                ->json();

            // Last.fm can report failures in the body of a successful response.
            if (! is_array($data) || isset($data['error'])) {
                throw new RuntimeException('Last.fm error: '.data_get($data, 'message', 'invalid response'));
            }

            return $data;
        });
    }
}
