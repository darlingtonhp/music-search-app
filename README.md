# Music Search App

Break out of your listening rut. The app reads your Last.fm history, shows how much you repeat yourself, and suggests what to play next, with the reason for each suggestion.

## The problem

It is easy to end up playing the same artists for months. Play-count pages tell you what you already know, and streaming recommendations rarely explain themselves. See [docs/REQUIREMENTS.md](docs/REQUIREMENTS.md) for the evidence, target user and requirements.

## Features

- **Ask AI:** describe what you're in the mood for and get artists with reasons and a song to start with, plus a written profile of your taste (Claude)
- **Weekly email:** three new artists and a forgotten favourite, if you opt in
- **Discover:** songs and artists similar to your recent favourites that aren't among your top artists, each labelled "Because you listen to ..."
- **Insights:** how concentrated your listening is, how far you strayed last month, and favourites you've stopped playing, tracked week by week
- **Listen list:** save artists to try; they're ticked off once you play them
- **Charts:** your top artists, tracks, albums and recent plays
- **Accounts:** email/password or Google sign-in, with your Last.fm username saved to your profile

Built with Laravel 11, React, Inertia and MySQL.

## Setup

You need PHP 8.2+, Composer, Node.js, MySQL and a [Last.fm API key](https://www.last.fm/api/account/create).

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set these in `.env`:

| Variable | Purpose |
|----------|---------|
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Your MySQL database |
| `LASTFM_API_KEY` | Required for all music data |
| `ANTHROPIC_API_KEY` | Optional, for AI features. Each request is billed to this key |
| `ANTHROPIC_MODEL`, `AI_DAILY_LIMIT` | Model (default `claude-opus-5-6`) and AI requests per user per day (default 20) |
| `MAIL_*` | Needed to deliver the weekly email; the default only writes it to the log |
| `LASTFM_DEFAULT_USERNAME` | Optional fallback for users with no saved username |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` | Optional, for Google sign-in |

Then:

```bash
php artisan migrate --seed
php artisan serve
npm run dev
```

Open `http://localhost:8000`, register, and add your Last.fm username under **Profile**. No listening history yet? Connect your music player to Last.fm ("scrobbling") first.

The weekly email also needs the scheduler: `php artisan schedule:work` locally, or a cron entry for `php artisan schedule:run` in production.

## Tests

```bash
npm run build      # page tests need the built assets
php artisan test   # uses in-memory SQLite
```

## Usage limits

Last.fm's [API terms](https://www.last.fm/api/tos) permit non-commercial use only. Get a commercial agreement before charging for this app or running ads.
