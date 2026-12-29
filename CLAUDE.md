# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

Laravel 11 + Inertia + React app. Users sign in with email/password or Google, then look up a Last.fm username to see charts, discover unfamiliar artists, and review how repetitive their listening is. Product requirements are in [docs/REQUIREMENTS.md](docs/REQUIREMENTS.md). See [README.md](README.md) for first-time setup.

## Commands

```bash
php artisan serve          # backend, http://localhost:8000
npm run dev                # Vite dev server (run alongside serve)
npm run build              # client and SSR bundles
php artisan migrate --seed # seeds test@example.com (password: "password")
vendor/bin/pint            # format PHP (--test to check only)
```

There is no JS linter or JS test runner.

### Tests

`phpunit.xml` points tests at in-memory SQLite. A cached config (`bootstrap/cache/config.php`) or `DB_*` variables set in the shell override this, and `RefreshDatabase` would then wipe that database.

```bash
npm run build      # first: page tests read the Vite manifest
php artisan test
php artisan test --filter=ProfileTest
php artisan test tests/Feature/Auth/AuthenticationTest.php
```

The four chart pages have no tests. With the SSR bundle built, Inertia calls its SSR server over HTTP, so tests that fake HTTP set `inertia.ssr.enabled` to false.

## Architecture

### Last.fm data flow

The four data pages (`/dashboard`, `/track`, `/artist`, `/album`) share one pattern:

1. The React page submits a plain GET form with `username` and `limit` (a full page load, not an Inertia visit).
2. The controller validates, resolves the username (query, then the user's saved `lastfm_username`, then `lastfm.default_username`), and returns early if the API key or username is missing.
3. It calls the `barryvanveen/lastfm` client, catching any `Throwable` into an `error` prop.
4. [InteractsWithLastfm](app/Http/Controllers/Concerns/InteractsWithLastfm.php) normalizes the raw API arrays into flat shapes that the JSX relies on.
5. The page renders from `filters`, `error`, `hasApiKey` and the data arrays.

A change to this pattern usually has to be repeated across all four controllers. Their pages share the form, state handling and layouts through [Music.jsx](resources/js/Components/Music.jsx).

The client is bound (not as a singleton) by the package's auto-discovered service provider, using `config('lastfm.api_key')`. Its query state accumulates on the instance, so call `$this->lastfm()` afresh for each request.

### Discover, Insights and Listen list

These do not use the package client. [ListeningHistory](app/Services/ListeningHistory.php) calls Last.fm through Laravel's `Http` facade, caching responses for an hour, and [Recommender](app/Services/Recommender.php) holds the suggestion and repetition logic. Add new analysis there, not in controllers. `saved_artists` rows are always reached through `$request->user()->savedArtists()`, which is what keeps lists private.

### AI features

[Claude](app/Services/Claude.php) is the only code that calls the Anthropic API (settings in `config/ai.php`); tests mock it. [MusicAssistant](app/Services/MusicAssistant.php) builds the prompts and checks suggested artists against Last.fm. [AskController](app/Http/Controllers/AskController.php) enforces the per-user daily limit, so route new AI actions through its `run` method.

### Scheduled email

`php artisan digest:send` runs Mondays at 08:00 (needs `php artisan schedule:work` or cron, and real `MAIL_*` settings).

### Database

Only the framework tables, `users`, `saved_artists` and `insight_snapshots` are in use. The `Track`, `Artist` and `Album` models, their factories, migrations and `Store*`/`Update*` form requests are unused scaffolding, and their schemas do not match the model `$fillable` lists.

### Auth

Laravel Breeze (Inertia React), plus Socialite for Google in [GoogleAuthController](app/Http/Controllers/GoogleAuthController.php) (`/auth` and `/auth/callback`). Google sign-in links to an existing account by email, and new Google users get a random password.

The data routes use the `verified` middleware, but `User` does not implement `MustVerifyEmail`, so verification is not currently enforced.

### Frontend

The theme is dark only (`<html class="dark">`), modelled on the OneUI admin template. [tailwind.config.js](tailwind.config.js) redefines the `slate` and `indigo` palettes, so use those for surfaces and accent. Signed-in pages use `AuthenticatedLayout` (`title`, `subtitle`) with `Card` and `StatTile` from `Music.jsx`; auth pages use `GuestLayout` with `AuthForm.jsx`.

Inertia page names map to files in `resources/js/Pages/`. `@/` resolves to `resources/js/`, and `route()` comes from Ziggy. [HandleInertiaRequests](app/Http/Middleware/HandleInertiaRequests.php) shares `auth.user` and `ziggy` with every page.
