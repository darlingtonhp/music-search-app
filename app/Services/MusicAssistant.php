<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

/**
 * AI features built on a listener's history. Only artist names and play counts
 * are sent to Claude, never the account's name or email.
 */
class MusicAssistant
{
    public function __construct(private Claude $claude, private ListeningHistory $history)
    {
    }

    /**
     * Artists matching a request in the listener's own words. Claude proposes and
     * Last.fm confirms: invented artists and ones already played are dropped.
     */
    public function recommend(string $username, string $request): array
    {
        $known = collect($this->history->topArtists($username, 'overall', 1000))
            ->map(fn (array $artist) => mb_strtolower($artist['name']))
            ->flip();

        $reply = $this->claude->json(
            'You are a music recommender. Suggest 12 real recording artists that fit the listener\'s request, '
            .'using their listening history to judge taste. Do not suggest artists already in the history. '
            .'Prefer a mix of well-known and less obvious names. For each, give one or two plain sentences on why '
            .'it fits this request and this listener, and one song to start with. If the request is not about '
            .'music, return an empty list.',
            $this->context($username)."\n\nRequest: {$request}",
            $this->object([
                'artists' => ['type' => 'array', 'items' => $this->object([
                    'name' => ['type' => 'string'],
                    'reason' => ['type' => 'string'],
                    'start_with' => ['type' => 'string'],
                ])],
            ]),
        );

        return collect($reply['artists'] ?? [])
            ->take(15)
            ->map(function (array $suggestion) use ($known) {
                $artist = $this->history->artist($suggestion['name']);

                if ($artist === null || $known->has(mb_strtolower($artist['name']))) {
                    return null;
                }

                return $artist + ['reason' => $suggestion['reason'], 'startWith' => $suggestion['start_with']];
            })
            ->filter()
            ->unique('name')
            ->values()
            ->all();
    }

    /**
     * A short written portrait of the listener's taste, refreshed at most daily.
     */
    public function tasteProfile(string $username): array
    {
        $key = 'taste:'.md5(mb_strtolower($username));

        return Cache::remember($key, now()->addDay(), fn () => $this->claude->json(
            'You describe a listener\'s music taste to the listener. Be specific and warm without flattery, '
            .'and base every statement on the artists and play counts given. Write a headline of at most eight '
            .'words, a summary of three or four sentences, three to five themes, and one suggestion for a '
            .'direction they have not explored.',
            $this->context($username),
            $this->object([
                'headline' => ['type' => 'string'],
                'summary' => ['type' => 'string'],
                'themes' => ['type' => 'array', 'items' => ['type' => 'string']],
                'try_next' => ['type' => 'string'],
            ]),
        ));
    }

    private function context(string $username): string
    {
        $lines = fn (string $period) => collect($this->history->topArtists($username, $period, 30))
            ->map(fn (array $artist) => "{$artist['name']} ({$artist['playcount']} plays)")
            ->implode("\n") ?: 'none';

        return "Most played, all time:\n{$lines('overall')}\n\nMost played, last 3 months:\n{$lines('3month')}";
    }

    private function object(array $properties): array
    {
        return [
            'type' => 'object',
            'properties' => $properties,
            'required' => array_keys($properties),
            'additionalProperties' => false,
        ];
    }
}
