<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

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

    /** Null when Last.fm doesn't know the artist. */
    public function artist(string $name): ?array
    {
        try {
            $artist = $this->call(['method' => 'artist.getInfo', 'artist' => $name, 'autocorrect' => 1])['artist'] ?? null;
        } catch (LastfmError) {
            return null;
        }

        return filled(data_get($artist, 'name'))
            ? ['name' => (string) $artist['name'], 'url' => data_get($artist, 'url')]
            : null;
    }

    /**
     * @return array<int, array{name: string, artist: string, url: ?string}>
     */
    public function topTracks(string $username, string $period, int $limit): array
    {
        $data = $this->call(['method' => 'user.getTopTracks', 'user' => $username, 'period' => $period, 'limit' => $limit]);

        return $this->tracks(data_get($data, 'toptracks.track', []));
    }

    /**
     * @return array<int, array{name: string, artist: string, url: ?string}>
     */
    public function similarTracks(string $artist, string $track, int $limit): array
    {
        $data = $this->call(['method' => 'track.getSimilar', 'artist' => $artist, 'track' => $track, 'limit' => $limit]);

        return $this->tracks(data_get($data, 'similartracks.track', []));
    }

    /**
     * Artists played since a Unix timestamp, each with the time of the latest play.
     *
     * @return array<string, int> lower-cased name => timestamp
     */
    public function playedSince(string $username, int $from): array
    {
        $data = $this->call(['method' => 'user.getRecentTracks', 'user' => $username, 'from' => $from, 'limit' => 200]);
        $played = [];

        foreach (data_get($data, 'recenttracks.track', []) as $track) {
            $name = mb_strtolower((string) data_get($track, 'artist.#text'));
            // The track playing right now has no date.
            $at = (int) data_get($track, 'date.uts', now()->timestamp);
            $played[$name] = max($at, $played[$name] ?? 0);
        }

        return $played;
    }

    private function tracks(array $tracks): array
    {
        return collect($tracks)
            ->map(fn (array $track) => [
                'name' => (string) data_get($track, 'name'),
                'artist' => (string) data_get($track, 'artist.name'),
                'url' => data_get($track, 'url'),
            ])
            ->filter(fn (array $track) => $track['name'] !== '' && $track['artist'] !== '')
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
                throw new LastfmError('Last.fm error: '.data_get($data, 'message', 'invalid response'));
            }

            return $data;
        });
    }
}
