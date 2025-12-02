<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Application\PlatformDomain;
use App\Notifications\Concerns\NotificationThemes;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorCodeNotification extends Notification implements ShouldQueue
{
    use NotificationThemes;
    use Queueable;

    public function __construct(
        private string $twoFactorCode,
        private PlatformDomain $platformDomain,
    ) {}

    public function via(): array
    {
        return ['mail', 'database'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return new MailMessage()
            ->from($this->fromEmailAddress(), $this->platformDomain->group?->name)
            ->subject('Verification Code')
            ->markdown(
                'mail.authentication.two-factor-code',
                [
                    'code' => $this->twoFactorCode,
                    ...$this->systemTheme($notifiable)->toArray(),
                ]
            );
    }

    public function toArray(): array
    {
        return [
            'code' => $this->twoFactorCode,
        ];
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
