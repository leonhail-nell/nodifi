<?php

declare(strict_types=1);

namespace App\ReferralHubs\Mail;

use App\Values\AustralianPhoneNumber;
use Carbon\Carbon;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use RuntimeException;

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
        if (is_null($this->agreement)) {
            throw new RuntimeException('A referral agreement is required to send this email');
        }

        return new Content(
            view: 'emails.templates.asset-finance-exchange.new-referral-agreement-accepted',
            with: [
                'firstName' => $this->requestedBy->first_name,
                'groupName' => $this->group->name,
                'groupEmail' => $this->group->email ?: '',
                'groupPhone' => AustralianPhoneNumber::make($this->group->phone ?: '')->formatted(),
                'executedBy' => $this->agreement->executedBy?->name ?? '',
                'executedAt' => $this->agreement->executed_at?->format('d/m/Y') ?: Carbon::now()->format('d/m/Y'),
            ],
        );
    }

    public function attachments(): array
    {
        if (filled($this->agreement?->document_path)) {
            return [
                Attachment::fromStorage($this->agreement->document_path)
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
