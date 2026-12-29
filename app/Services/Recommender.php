<?php

namespace App\Services;

use Illuminate\Support\Collection;

class Recommender
{
    private const SEEDS = 5;

    public function __construct(private ListeningHistory $history)
    {
    }

    /**
     * Artists similar to the user's recent favourites that are not already in their history.
     */
    public function discover(string $username, int $limit = 12): array
    {
        $seeds = $this->history->topArtists($username, '3month', self::SEEDS);

        if ($seeds === []) {
            $seeds = $this->history->topArtists($username, 'overall', self::SEEDS);
        }

        if ($seeds === []) {
            return [];
        }

        $known = $this->names($this->history->topArtists($username, 'overall', 1000))
            ->merge($this->names($seeds))
            ->flip();

        $candidates = [];

        foreach ($seeds as $seed) {
            foreach ($this->history->similarArtists($seed['name'], 30) as $similar) {
                $key = mb_strtolower($similar['name']);

                if ($known->has($key)) {
                    continue;
                }

                $candidates[$key] ??= ['name' => $similar['name'], 'url' => $similar['url'], 'score' => 0, 'because' => []];
                $candidates[$key]['score'] += $similar['match'];
                $candidates[$key]['because'][] = $seed['name'];
            }
        }

        return collect($candidates)->sortByDesc('score')->take($limit)->values()->all();
    }

    /**
     * Songs similar to recent favourites, by artists the user hasn't played much.
     */
    public function discoverTracks(string $username, int $limit = 10): array
    {
        $known = $this->names($this->history->topArtists($username, 'overall', 1000))->flip();
        $tracks = [];

        foreach ($this->history->topTracks($username, '3month', self::SEEDS) as $seed) {
            foreach ($this->history->similarTracks($seed['artist'], $seed['name'], 20) as $similar) {
                if (! $known->has(mb_strtolower($similar['artist']))) {
                    $key = mb_strtolower($similar['artist'].'|'.$similar['name']);
                    $tracks[$key] ??= $similar + ['because' => "{$seed['name']} by {$seed['artist']}"];
                }
            }
        }

        // One song per artist keeps the list varied.
        return collect($tracks)->unique('artist')->take($limit)->values()->all();
    }

    /**
     * How repetitive the user's listening is, and which favourites they have drifted from.
     * Returns null when there is no history to analyse.
     */
    public function insights(string $username): ?array
    {
        $allTime = collect($this->history->topArtists($username, 'overall', 1000));
        $totalPlays = $allTime->sum('playcount');

        if ($totalPlays === 0) {
            return null;
        }

        $favourites = $allTime->take(50);
        $lastQuarter = $this->names($this->history->topArtists($username, '3month', 1000))->flip();
        $lastMonth = collect($this->history->topArtists($username, '1month', 200));
        $monthPlays = $lastMonth->sum('playcount');
        $favouriteNames = $this->names($favourites->all())->flip();

        $outsideFavourites = $lastMonth
            ->reject(fn (array $artist) => $favouriteNames->has(mb_strtolower($artist['name'])))
            ->sum('playcount');

        return [
            'topTenShare' => (int) round($allTime->take(10)->sum('playcount') / $totalPlays * 100),
            'explorationShare' => $monthPlays > 0 ? (int) round($outsideFavourites / $monthPlays * 100) : null,
            'forgotten' => $favourites
                ->reject(fn (array $artist) => $lastQuarter->has(mb_strtolower($artist['name'])))
                ->take(10)
                ->values()
                ->all(),
        ];
    }

    private function names(array $artists): Collection
    {
        return collect($artists)->map(fn (array $artist) => mb_strtolower($artist['name']));
    }
}
