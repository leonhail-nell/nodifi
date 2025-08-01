<?php

declare(strict_types=1);

namespace App\Notifications\Concerns;

use App\Actions\Notifications\ResolveNotificationThemeAction;
use App\Data\NotificationThemeData;
use App\User;

trait NotificationThemes
{
    public function systemTheme(User $user): NotificationThemeData
    {
        return (new ResolveNotificationThemeAction())
            ->forSystemNotification($user);
    }

    public function clientTheme(User $user): NotificationThemeData
    {
        return (new ResolveNotificationThemeAction())
            ->forClientNotification($user);
    }

    public function contextTheme(): NotificationThemeData
    {
        return (new ResolveNotificationThemeAction())
            ->forCurrentContext();
    }
}
