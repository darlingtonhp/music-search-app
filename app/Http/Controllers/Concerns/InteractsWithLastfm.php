<?php

namespace App\Http\Controllers\Concerns;

use Barryvanveen\Lastfm\Lastfm;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

trait InteractsWithLastfm
{
    protected function lastfm(): Lastfm
    {
        return app(Lastfm::class);
    }

    protected function username(Request $request): string
    {
        return trim((string) ($request->query('username')
            ?: $request->user()->lastfm_username
            ?: config('lastfm.default_username')));
    }

    protected function normalizeTracks(array $tracks): array
    {
        return collect($tracks)
            ->map(function ($track) {
                return [
                    'name' => Arr::get($track, 'name'),
                    'artist' => $this->stringValue(Arr::get($track, 'artist')),
                    'album' => $this->stringValue(Arr::get($track, 'album')),
                    'playcount' => (int) Arr::get($track, 'playcount', 0),
                    'url' => Arr::get($track, 'url'),
                    'image' => $this->firstImage($track),
                ];
            })
            ->filter(fn (array $track) => filled($track['name']))
            ->values()
            ->all();
    }

    protected function normalizeArtists(array $artists): array
    {
        return collect($artists)
            ->map(function ($artist) {
                return [
                    'name' => Arr::get($artist, 'name'),
                    'playcount' => (int) Arr::get($artist, 'playcount', 0),
                    'listeners' => (int) Arr::get($artist, 'listeners', 0),
                    'url' => Arr::get($artist, 'url'),
                    'image' => $this->firstImage($artist),
                ];
            })
            ->filter(fn (array $artist) => filled($artist['name']))
            ->values()
            ->all();
    }

    protected function normalizeAlbums(array $albums): array
    {
        return collect($albums)
            ->map(function ($album) {
                return [
                    'name' => Arr::get($album, 'name'),
                    'artist' => $this->stringValue(Arr::get($album, 'artist')),
                    'playcount' => (int) Arr::get($album, 'playcount', 0),
                    'url' => Arr::get($album, 'url'),
                    'image' => $this->firstImage($album),
                ];
            })
            ->filter(fn (array $album) => filled($album['name']))
            ->values()
            ->all();
    }

    protected function normalizeRecentTracks(array $tracks): array
    {
        return collect($tracks)
            ->map(function ($track) {
                return [
                    'name' => Arr::get($track, 'name'),
                    'artist' => $this->stringValue(Arr::get($track, 'artist')),
                    'album' => $this->stringValue(Arr::get($track, 'album')),
                    'played_at' => Arr::get($track, 'date.#text'),
                    'now_playing' => Arr::get($track, '@attr.nowplaying') === 'true',
                    'url' => Arr::get($track, 'url'),
                    'image' => $this->firstImage($track),
                ];
            })
            ->filter(fn (array $track) => filled($track['name']))
            ->values()
            ->all();
    }

    protected function firstImage(array $item): ?string
    {
        $images = Arr::get($item, 'image');

        if (! is_array($images)) {
            return null;
        }

        foreach (['extralarge', 'large', 'medium', 'small'] as $size) {
            foreach ($images as $image) {
                if (Arr::get($image, 'size') !== $size) {
                    continue;
                }

                $url = Arr::get($image, '#text');

                if (is_string($url) && $url !== '') {
                    return $url;
                }
            }
        }

        foreach ($images as $image) {
            $url = Arr::get($image, '#text');

            if (is_string($url) && $url !== '') {
                return $url;
            }
        }

        return null;
    }

    protected function stringValue(mixed $value): ?string
    {
        if (is_string($value)) {
            return $value !== '' ? $value : null;
        }

        if (! is_array($value)) {
            return null;
        }

        $candidate = Arr::get($value, '#text') ?? Arr::get($value, 'name');

        return is_string($candidate) && $candidate !== '' ? $candidate : null;
    }
}
