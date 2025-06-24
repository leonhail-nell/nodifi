<?php

declare(strict_types=1);

namespace App\Mail\Authentication;

use App\Models\Application\PlatformDomain;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class AccountCreated extends Mailable
{
    use Queueable, SerializesModels;

    public string $name;

    public string $url;

    public ?string $messageFooter;

    public string $introducerGroupName;

    private PlatformDomain $platformDomain;

    public function __construct(User $user, string $url, PlatformDomain $platformDomain)
    {
        $this->name = $user->preferred_name ?? $user->first_name ?? '';
        $this->url = $url;
        $this->platformDomain = $platformDomain;
        $this->introducerGroupName = $user->defaultGroup->name ?? '';
        $this->messageFooter = $this->resolveMessageFooter();
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.authentication.account-created',
        );
    }

    private function resolveMessageFooter(): ?string
    {
        $platform = $this->platformDomain->platform;
        $group = $this->platformDomain->group;

        return match (true) {
            $platform->isAfx() => config('mail.from.afx.address'),
            $platform->isIntroducer() => empty($group->phone)
                ? $group?->email
                : sprintf('%s • %s', $group->email, AustralianPhoneNumber::format($group->phone)),
            default => null
        };
    }
}
