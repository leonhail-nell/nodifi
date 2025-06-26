<?php

declare(strict_types=1);

namespace App\Notifications\Concerns;

use App\Actions\Notifications\ResolveNotificationThemeAction;
use App\User;

trait NotificationThemes
{
    public function systemTheme(User $user)
    {
        return (new ResolveNotificationThemeAction())
            ->forSystemNotification($user)
            ->toArray();
    }

    public function clientTheme(User $user)
    {
        return (new ResolveNotificationThemeAction())
            ->forClientNotification($user)
            ->toArray();
    }

    public function contextTheme()
    {
        return (new ResolveNotificationThemeAction())
            ->forCurrentContext()
            ->toArray();
    }
}
