<?php

declare(strict_types=1);

namespace App\ReferralHubs\Mail;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewReferralAgreementAcceptedMailable extends ReferralHubMailable
{
    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->getFromAddress(),
            subject: 'New Referral Agreement Accepted | Asset Finance Exchange',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.templates.asset-finance-exchange.new-referral-agreement-accepted',
            with: [
                'firstName' => $this->requestedBy->first_name,
                'groupName' => $this->group->name,
            ],
        );
    }
}
