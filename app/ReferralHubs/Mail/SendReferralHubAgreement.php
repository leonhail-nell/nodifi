<?php

declare(strict_types=1);

namespace App\ReferralHubs\Mail;

use App\Enums\Crm;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class SendReferralHubAgreement extends ReferralHubMailable
{
    public function envelope(): Envelope
    {
        return new Envelope(
            from: $this->getFromAddress(),
            subject: $this->getSubject(),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->getView(),
            with: [
                'requestedByName' => $this->requestedBy->name,
                'referralHubName' => $this->referralHub->name,
                'urlRedirect' => $this->resolveRedirectUrl("/marketplace/{$this->referralHub->id}/agreement"),
            ],
        );
    }

    private function getView(): string
    {
        return match ($this->group->crm) {
            Crm::MyCRM => 'emails.templates.asset-finance-exchange.request-referral-agreement',
            default => 'emails.templates.asset-finance-exchange.approve-referral-agreement',
        };
    }

    private function getSubject(): string
    {
        return match ($this->group->crm) {
            Crm::MyCRM => 'Referral Agreement Request | Asset Finance Exchange',
            default => 'Referral Agreement for Approval | Asset Finance Exchange',
        };
    }
}
