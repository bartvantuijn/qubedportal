<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class SubscriptionRenewalReminderMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /** @param Collection<int, \App\Models\Subscription> $subscriptions */
    public function __construct(public readonly Collection $subscriptions) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Herinnering abonnementen verlengen'));
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.subscription-renewal-reminder');
    }
}
