<?php

namespace App\Services;

use App\Models\User;

/**
 * Keeps one Insights reading a day, so a listener can see whether the rut is breaking.
 */
class Trends
{
    public function record(User $user, array $insights): void
    {
        $user->insightSnapshots()->updateOrCreate(
            ['lastfm_username' => $user->lastfm_username, 'taken_on' => now()->toDateString()],
            ['top_ten_share' => $insights['topTenShare'], 'exploration_share' => $insights['explorationShare']],
        );
    }

    /**
     * The latest reading of each of the last 8 weeks that has one, oldest first.
     */
    public function weekly(User $user): array
    {
        return $user->insightSnapshots()
            ->where('lastfm_username', $user->lastfm_username)
            ->where('taken_on', '>=', now()->subWeeks(8)->toDateString())
            ->orderBy('taken_on')
            ->get()
            ->keyBy(fn ($snapshot) => date('o-W', strtotime($snapshot->taken_on)))
            ->map(fn ($snapshot) => [
                'date' => substr($snapshot->taken_on, 0, 10),
                'topTenShare' => $snapshot->top_ten_share,
                'explorationShare' => $snapshot->exploration_share,
            ])
            ->values()
            ->all();
    }
}
