<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ListeningHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Response;
use Throwable;

class SavedArtistController extends Controller
{
    public function index(Request $request, ListeningHistory $history): Response
    {
        $this->markPlayed($request->user(), $history);

        return inertia('ListenList/Index', [
            'artists' => $request->user()->savedArtists()->orderBy('listened_at')->latest('id')->get(),
        ]);
    }

    /** Ticks off saved artists that have been played since they were saved. */
    private function markPlayed(User $user, ListeningHistory $history): void
    {
        $waiting = $user->savedArtists()->whereNull('listened_at')->where('auto_mark', true)->get();

        if ($waiting->isEmpty() || blank($user->lastfm_username) || blank(config('lastfm.api_key'))) {
            return;
        }

        try {
            $played = $history->playedSince($user->lastfm_username, $waiting->min('created_at')->timestamp);
        } catch (Throwable $exception) {
            report($exception);

            return;
        }

        foreach ($waiting as $artist) {
            $at = $played[mb_strtolower($artist->name)] ?? null;

            if ($at !== null && $at >= $artist->created_at->timestamp) {
                $artist->update(['listened_at' => Carbon::createFromTimestamp($at)]);
            }
        }
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'url:https', 'max:255'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $request->user()->savedArtists()->firstOrCreate(['name' => $validated['name']], $validated);

        return back();
    }

    public function update(Request $request, int $savedArtist): RedirectResponse
    {
        $validated = $request->validate(['listened' => ['required', 'boolean']]);

        $request->user()->savedArtists()->findOrFail($savedArtist)
            ->update(['listened_at' => $validated['listened'] ? now() : null, 'auto_mark' => false]);

        return back();
    }

    public function destroy(Request $request, int $savedArtist): RedirectResponse
    {
        $request->user()->savedArtists()->findOrFail($savedArtist)->delete();

        return back();
    }
}
