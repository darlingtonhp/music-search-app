<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class SavedArtistController extends Controller
{
    public function index(Request $request): Response
    {
        return inertia('ListenList/Index', [
            'artists' => $request->user()->savedArtists()->orderBy('listened_at')->latest('id')->get(),
        ]);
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
            ->update(['listened_at' => $validated['listened'] ? now() : null]);

        return back();
    }

    public function destroy(Request $request, int $savedArtist): RedirectResponse
    {
        $request->user()->savedArtists()->findOrFail($savedArtist)->delete();

        return back();
    }
}
