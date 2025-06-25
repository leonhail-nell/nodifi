<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Mail\Authentication\AccountCreated;
use App\Mail\Authentication\ResetPassword;
use App\Models\Application\PlatformDomain;
use App\User;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Notifications\Notification;
use Uri;

class AccountCreatedNotification extends Notification
{
    public function __construct(private string $token, private PlatformDomain $platformDomain) {}

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): Mailable
    {
        $url = Uri::to("account-setup/{$this->token}")
            ->withQuery(['email' => $notifiable->email])
            ->value();

        return (new AccountCreated($notifiable, $url, $this->platformDomain))
            ->to($notifiable->email)
            ->subject('Portal Account Created')
            ->from('noreply@portal.broker');
    }

    public function toArray(): array
    {
        return [];
    }
}
