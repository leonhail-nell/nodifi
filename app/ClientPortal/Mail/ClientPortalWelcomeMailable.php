<?php

declare(strict_types=1);

namespace App\ClientPortal\Mail;

use App\Data\NotificationThemeData;
use App\Models\Application\Person;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class ClientPortalWelcomeMailable extends Mailable
{
    use Queueable, SerializesModels;

    public string $name;

    public ?string $messageFooter;

    public string $primaryColour;

    public string $accentColour;

    public ?string $logo;

    public function __construct(
        Person $client,
        public string $url,
        NotificationThemeData $theme,
    ) {
        $this->name = $client->first_name ?? $client->display_name;
        $this->messageFooter = null;
        $this->primaryColour = $theme->primaryColour;
        $this->accentColour = $theme->accentColour;
        $this->logo = $theme->logo;
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.authentication.client-portal-welcome',
        );
    }
}
