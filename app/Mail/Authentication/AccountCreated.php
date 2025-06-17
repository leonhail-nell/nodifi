<?php

declare(strict_types=1);

namespace App\Mail\Authentication;

use App\Values\AustralianPhoneNumber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountCreated extends Mailable
{
    use Queueable, SerializesModels;

    public string $color;

    public string $url;

    public string $name;

    public string $logo;

    public string $groupName;

    public string $groupEmail;

    public string $groupPhone;

    public function __construct($name, $url, $defaultGroup)
    {
        $this->url = $url;
        $this->name = $name;
        $this->logo = global_asset('assets/img/nodifi-logo.svg') ?? $defaultGroup->settings->theme->logoPath;
        $this->color = $defaultGroup->settings->theme->primaryColour;
        $this->groupName = $defaultGroup->name;
        $this->groupEmail = $defaultGroup->email;
        $this->groupPhone = AustralianPhoneNumber::format($defaultGroup->phone ?? '');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Account Created',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.authentication.account-created',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
