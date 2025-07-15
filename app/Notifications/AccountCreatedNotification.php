<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Mail\Authentication\AccountCreated;
use App\Models\Application\PlatformDomain;
use App\Notifications\Concerns\NotificationThemes;
use App\User;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Notifications\Notification;
use Uri;

class AccountCreatedNotification extends Notification
{
    use NotificationThemes;

    public function __construct(private string $token, private PlatformDomain $platformDomain) {}

    public function via(): array
    {
        return ['mail', 'database'];
    }

    public function toMail(User $notifiable): Mailable
    {
        $url = Uri::to("account-setup/{$this->token}")
            ->withQuery(['email' => $notifiable->email])
            ->withHost($this->platformDomain->domain)
            ->value();

        return (new AccountCreated($notifiable, $url, $this->platformDomain))
            ->to($notifiable->email)
            ->from(config('mail.from.introducer-portal.address'), $this->platformDomain->group?->name)
            ->with($this->systemTheme($notifiable))
            ->subject('Account Created');
    }

    public function toArray(): array
    {
        return [];
    }
}
