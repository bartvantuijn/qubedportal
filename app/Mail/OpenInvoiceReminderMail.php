<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class OpenInvoiceReminderMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /** @param Collection<int, \App\Models\Invoice> $invoices */
    public function __construct(public readonly Collection $invoices) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Herinnering openstaande facturen'));
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.open-invoice-reminder');
    }
}
