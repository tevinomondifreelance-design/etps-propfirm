<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CapitalProviderDailyReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $name,
        public readonly array $summary
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'ETPS Capital Daily Report'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.capital-provider-daily-report'
        );
    }
}
