<?php

namespace App\Http\Controllers;

use App\Services\MusicAssistant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Inertia\Response;
use Throwable;

class AskController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->ask($request);
    }

    public function store(Request $request, MusicAssistant $assistant): Response
    {
        $prompt = $request->validate(['prompt' => ['required', 'string', 'max:300']])['prompt'];

        [$suggestions, $error] = $this->run($request, fn (string $username) => $assistant->recommend($username, $prompt));

        return $this->ask($request, $prompt, $suggestions, $error);
    }

    public function profile(Request $request, MusicAssistant $assistant): Response
    {
        [$profile, $error] = $this->run($request, fn (string $username) => $assistant->tasteProfile($username));

        return inertia('Ask/Index', $this->props($request) + ['profile' => $profile, 'error' => $error]);
    }

    private function ask(Request $request, string $prompt = '', ?array $suggestions = null, ?string $error = null): Response
    {
        return inertia('Ask/Index', $this->props($request) + compact('prompt', 'suggestions', 'error'));
    }

    private function props(Request $request): array
    {
        return [
            'savedNames' => $request->user()->savedArtists()->pluck('name'),
            'ready' => filled(config('ai.api_key')) && filled(config('lastfm.api_key')),
        ];
    }

    /**
     * Runs a paid AI action for the user's saved Last.fm account, within their daily allowance.
     *
     * @return array{0: ?array, 1: ?string} result and error message
     */
    private function run(Request $request, Closure $action): array
    {
        $username = $request->user()->lastfm_username;
        $limit = 'ai:'.$request->user()->id;

        if (blank(config('ai.api_key')) || blank(config('lastfm.api_key'))) {
            return [null, 'Set ANTHROPIC_API_KEY and LASTFM_API_KEY in your .env file to use AI features.'];
        }

        if (blank($username)) {
            return [null, 'Save your Last.fm username on your profile first.'];
        }

        if (RateLimiter::tooManyAttempts($limit, config('ai.daily_limit'))) {
            return [null, "You've used today's AI requests. Try again tomorrow."];
        }

        RateLimiter::hit($limit, 60 * 60 * 24);

        try {
            return [$action($username), null];
        } catch (Throwable $exception) {
            report($exception);

            return [null, 'The AI assistant is unavailable right now. Please try again.'];
        }
    }
}
