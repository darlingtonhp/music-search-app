# Requirements

## Problem

Many listeners end up replaying the same music. In a [National Rail commissioned survey of 2,000 UK adults](https://djmag.com/news/almost-half-of-uk-adults-havent-listened-full-album-past-year-survey-finds), 70% of self-described serious music fans said they regularly listen to the same songs and artists. Streaming recommendations rarely say why something was suggested, and they only see what was played on their own service.

Last.fm already records listening across services, but a list of play counts does not tell a listener what to do next.

This is a hypothesis drawn from public sources. It has not been validated with our own users.

## Target user

Someone who already scrobbles to Last.fm (from Spotify, Apple Music or a desktop player) and wants to widen or revisit what they listen to.

## Functional requirements

| ID | As a listener I want to... | Acceptance criteria | Status |
|----|----------------------------|---------------------|--------|
| F1 | save my Last.fm username once | Set on the profile page; used by every data page; a typed username overrides it | Done |
| F2 | find artists I don't already play | Based on my top 5 artists of the last 3 months (all time if none); excludes artists in my top artists; ranked by similarity | Done |
| F3 | know why each artist is suggested | Each suggestion names the artists it came from | Done |
| F4 | see how repetitive my listening is | Share of all-time plays held by my top 10 artists; share of last month's plays outside my all-time top 50 | Done |
| F5 | rediscover favourites I've dropped | Up to 10 artists from my all-time top 50 with no plays in the last 3 months | Done |
| F6 | keep a list of artists to try | Save from Discover or Insights, tick off as listened, remove; private to my account; no duplicates | Done |
| F7 | ask for music in my own words | AI suggestions with a reason and a starting song; artists unknown to Last.fm or already played are dropped | Done |
| F8 | read a portrait of my taste | AI summary based on artist names and play counts; refreshed at most daily | Done |
| F9 | get songs, not just artists | Songs similar to my recent top tracks, by artists outside my history, one per artist | Done |
| F10 | see whether I am breaking out of a rut | One Insights reading per day for my saved account; shown week by week for 8 weeks | Done |
| F11 | have saved artists ticked off for me | Marked when played after saving (checks the latest 200 plays); unticking by hand sticks | Done |
| F12 | get a weekly email | Opt-in; three new artists and one forgotten favourite | Done |

## Non-functional requirements

- A Last.fm failure shows a message and does not break the page.
- Discover and Insights cache Last.fm responses for one hour to limit API calls.
- Saved links must be HTTPS.
- AI features send the request and artist play counts to Anthropic, never the user's name or email, and the page says so.
- Each user has a daily allowance of AI requests (`AI_DAILY_LIMIT`), because every request costs money.

## Constraints

- [Last.fm's API terms](https://www.last.fm/api/tos) allow non-commercial use only. Charging for this product or running ads needs a commercial agreement with Last.fm first.
- Users need a Last.fm account with listening history, so people who don't scrobble get nothing from the app.
- "Familiar" and "forgotten" are judged from at most 1,000 top artists per period.

## Later candidates

Not built. Validate the core idea with a few real listeners first.

- Follow-up questions on the Ask page.
- Playlist export to a streaming service.
