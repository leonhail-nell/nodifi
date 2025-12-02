<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Mail\Authentication\AccountCreated;
use App\Models\Application\PlatformDomain;
use App\Notifications\Concerns\NotificationThemes;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Uri;

class AccountCreatedNotification extends Notification implements ShouldQueue
{
    use NotificationThemes;
    use Queueable;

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
            ->from($this->fromEmailAddress(), $this->platformDomain->group?->name)
            ->with($this->systemTheme($notifiable)->toArray())
            ->subject('Account Created');
    }

    public function toArray(): array
    {
        return [];
    }

    private function fromEmailAddress(): string
    {
        return match (true) {
            $this->platformDomain->platform->isNodifi() => config('mail.from.nodifi.address') ?: '',
            $this->platformDomain->platform->isCustomerPortal() => config('mail.from.customer-portal.address') ?: '',
            default => config('mail.from.introducer-portal.address') ?: '',
        };
    }
}
