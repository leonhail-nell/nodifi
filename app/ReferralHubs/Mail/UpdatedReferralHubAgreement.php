<?php

declare(strict_types=1);

namespace App\ReferralHubs\Mail;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class UpdatedReferralHubAgreement extends ReferralHubMailable
{
    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->getFromAddress(),
            subject: 'Referral Agreement for Sign Off | Asset Finance Exchange',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.templates.asset-finance-exchange.updated-referral-agreement',
            with: [
                'forMlp' => $this->forMlp,
                'requestedByName' => $this->requestedBy->first_name,
                'referralHubName' => $this->referralHub->name,
                'urlRedirect' => $this->resolveRedirectUrl("/marketplace/{$this->referralHub->id}/agreement"),
                'buttonLabel' => $this->getButtonLabel(),
            ],
        );
    }
}
