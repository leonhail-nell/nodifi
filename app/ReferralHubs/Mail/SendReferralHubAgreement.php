<?php

declare(strict_types=1);

namespace App\ReferralHubs\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendReferralHubAgreement extends Mailable
{
    use Queueable, SerializesModels;

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Send Referral Hub Agreement',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: 'Something',
        );
    }
}
