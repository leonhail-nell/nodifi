<?php

declare(strict_types=1);

namespace App\Equifax\Mail;

use Carbon\CarbonInterface;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class EquifaxBillingReportMailable extends Mailable
{
    public function __construct(
        public string $csv,
        public CarbonInterface $startDate,
        public string $fileName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: config('mail.from.nodifi.address'),
            subject: "Equifax Billing Report for {$this->startDate->format('F Y')}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.templates.equifax.billing-report',
            with: ['start' => $this->startDate->format('F Y')],
        );
    }

    public function attachments(): array
    {
        if (blank($this->csv)) {
            return [];
        }

        return [
            Attachment::fromData(fn () => $this->csv, $this->fileName)
                ->withMime('text/csv'),
        ];
    }
}
