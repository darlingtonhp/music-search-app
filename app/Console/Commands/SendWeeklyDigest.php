<?php

namespace App\Console\Commands;

use App\Mail\WeeklyDigest;
use App\Models\User;
use App\Services\Recommender;
use App\Services\Trends;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendWeeklyDigest extends Command
{
    protected $signature = 'digest:send';

    protected $description = 'Email subscribers three new artists and one forgotten favourite';

    public function handle(Recommender $recommender, Trends $trends): int
    {
        if (blank(config('lastfm.api_key'))) {
            $this->error('Set LASTFM_API_KEY first.');

            return self::FAILURE;
        }

        $sent = 0;

        User::where('weekly_digest', true)->whereNotNull('lastfm_username')->each(
            function (User $user) use ($recommender, $trends, &$sent) {
                // One listener's failure must not stop everyone else's email.
                try {
                    $artists = $recommender->discover($user->lastfm_username, 3);
                    $insights = $recommender->insights($user->lastfm_username);

                    if ($insights !== null) {
                        $trends->record($user, $insights);
                    }

                    if ($artists === []) {
                        return;
                    }

                    $forgotten = $insights['forgotten'] ?? [];

                    Mail::to($user)->send(new WeeklyDigest(
                        $user,
                        $artists,
                        $forgotten === [] ? null : $forgotten[array_rand($forgotten)],
                    ));
                    $sent++;
                } catch (Throwable $exception) {
                    report($exception);
                }
            }
        );

        $this->info("Sent {$sent} emails.");

        return self::SUCCESS;
    }
}
