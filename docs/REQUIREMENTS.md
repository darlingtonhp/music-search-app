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

## Non-functional requirements

- A Last.fm failure shows a message and does not break the page.
- Discover and Insights cache Last.fm responses for one hour to limit API calls.
- Saved links must be HTTPS.

## Constraints

- [Last.fm's API terms](https://www.last.fm/api/tos) allow non-commercial use only. Charging for this product or running ads needs a commercial agreement with Last.fm first.
- Users need a Last.fm account with listening history, so people who don't scrobble get nothing from the app.
- "Familiar" and "forgotten" are judged from at most 1,000 top artists per period.

## Later candidates

Not built. Validate the core idea with a few real listeners before choosing.

- Weekly email with three new artists and one forgotten favourite.
- Trend of the Insights figures over time, to show whether the rut is breaking.
- Mark saved artists as listened automatically from recent plays.
- Track-level suggestions using `track.getSimilar`.
