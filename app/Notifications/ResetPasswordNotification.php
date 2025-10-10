<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Mail\Authentication\ResetPassword;
use App\Models\Application\PlatformDomain;
use App\Notifications\Concerns\NotificationThemes;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Uri;

class ResetPasswordNotification extends Notification implements ShouldQueue
{
    use NotificationThemes;
    use Queueable;

    public function __construct(private string $token, private PlatformDomain $platformDomain) {}

    public function via(): array
    {
        return ['mail', 'database'];
    }

    public function toMail(User $notifiable): Mailable|MailMessage
    {
        $url = Uri::to("reset-password/{$this->token}")
            ->withQuery(['email' => $notifiable->email])
            ->withHost($this->platformDomain->domain)
            ->value();

        if ($this->platformDomain->platform->isAfx()) {
            return (new MailMessage())
                ->subject('Reset Account Password | Asset Finance Exchange')
                ->from(config('mail.from.afx.address'), config('mail.from.afx.name'))
                ->view('emails.templates.asset-finance-exchange.reset-password', [
                    'body' => [
                        'name' => $notifiable->name,
                        'url' => $url,
                    ],
                ]);
        }

        return (new ResetPassword($notifiable, $url, $this->platformDomain))
            ->to($notifiable->email)
            ->from($this->fromEmailAddress(), $this->platformDomain->group?->name)
            ->with($this->resolveTheme($notifiable))
            ->subject('Reset Account Password');
    }

    public function toArray(): array
    {
        return [];
    }

    private function fromEmailAddress(): string
    {
        return match (true) {
            $this->platformDomain->platform->isCustomerPortal() => config('mail.from.customer-portal.address') ?: '',
            $this->platformDomain->platform->isNodifi() => config('mail.from.nodifi.address') ?: '',
            default => config('mail.from.introducer-portal.address') ?: '',
        };
    }

    private function resolveTheme(User $notifiable): array
    {
        return match (true) {
            $this->platformDomain->platform->isCustomerPortal() => $this->clientTheme($notifiable)->toArray(),
            default => $this->systemTheme($notifiable)->toArray(),
        };
    }
}
