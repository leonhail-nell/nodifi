<?php

declare(strict_types=1);

namespace App\Notifications\Concerns;

use App\Actions\Notifications\ResolveNotificationThemeAction;
use App\User;

trait NotificationThemes
{
    /**
     * @return array{primaryColour: string, accentColour: string, logo: ?string}
     */
    public function systemTheme(User $user): array
    {
        return (new ResolveNotificationThemeAction())
            ->forSystemNotification($user)
            ->toArray();
    }

    /**
     * @return array{primaryColour: string, accentColour: string, logo: ?string}
     */
    public function clientTheme(User $user): array
    {
        return (new ResolveNotificationThemeAction())
            ->forClientNotification($user)
            ->toArray();
    }

    /**
     * @return array{primaryColour: string, accentColour: string, logo: ?string}
     */
    public function contextTheme(): array
    {
        return (new ResolveNotificationThemeAction())
            ->forCurrentContext()
            ->toArray();
    }
}
