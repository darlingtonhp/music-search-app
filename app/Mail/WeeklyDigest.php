<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class WeeklyDigest extends Mailable
{
    public function __construct(public User $user, public array $artists, public ?array $forgotten)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your week in music: new artists to try');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.weekly-digest');
    }
}
