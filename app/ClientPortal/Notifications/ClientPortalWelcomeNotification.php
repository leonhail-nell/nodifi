<?php

declare(strict_types=1);

namespace App\ClientPortal\Notifications;

use App\ClientPortal\Mail\ClientPortalWelcomeMailable;
use App\Enums\Platform;
use App\Models\Application\Person;
use App\Models\Application\PlatformDomain;
use App\Notifications\Concerns\NotificationThemes;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Notifications\Notification;
use Uri;

class ClientPortalWelcomeNotification extends Notification
{
    use NotificationThemes;
    use Queueable;

    public function __construct(
        private User $broker,
        private Person $client,
        private string $token,
    ) {}

    public function via(): array
    {
        return [
            'mail',
            'database',
        ];
    }

    public function toMail(): Mailable
    {
        return (new ClientPortalWelcomeMailable(
            client: $this->client,
            url: $this->url(),
            theme: $this->systemTheme($this->broker)
        ))
            ->from(config('mail.from.nodifi.address'), 'Nodifi')
            ->subject('Welcome')
            ->to($this->client->email ?? '');
    }

    public function toDatabase(): array
    {
        return [
            'url' => $this->url(),
            ...$this->systemTheme($this->broker)->toArray(),
        ];
    }

    private function url(): string
    {
        $platformDomain = PlatformDomain::wherePlatformId(Platform::CustomerPortal->id())
            ->whereGroupId($this->broker->defaultGroup?->id)
            ->firstOrFail();

        return Uri::to("account-setup/{$this->token}")
            ->withScheme('https')
            ->withHost($platformDomain->domain)
            ->withQuery(['email' => $this->client->email])
            ->value();
    }
}
