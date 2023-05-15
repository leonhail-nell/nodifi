<?php

declare(strict_types=1);

namespace App\Providers;

use App\Data\NotificationData;
use App\Enums\NotificationType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\ServiceProvider;

class InertiaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        RedirectResponse::macro('withNotification', function (NotificationType $type, string $title, string $message) {
            /** @var \Illuminate\Http\RedirectResponse $this */
            return tap($this, fn ($response) => $response->getSession()->flash(
                'notification',
                NotificationData::from([
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                ])
            ));
        });
    }
}
