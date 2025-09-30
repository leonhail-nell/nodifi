<?php

declare(strict_types=1);

namespace App\Actions\Notifications;

use App\Data\NotificationThemeData;
use App\Enums\Platform as EnumsPlatform;
use App\Models\Application\Group;
use App\Models\Application\Platform;
use App\User;
use Context;
use RuntimeException;

class ResolveNotificationThemeAction
{
    public function __invoke(
        ?Platform $platform,
        ?Group $group,
        bool $isForSystemNotification = false,
    ): NotificationThemeData {
        throw_if(
            is_null($platform),
            new RuntimeException('Platform context is not set.')
        );

        throw_if(
            ($platform->isCustomerPortal() || $platform->isIntroducer()) && is_null($group),
            new RuntimeException('Group context is required for Introducer or Customer portal platform.')
        );

        return match (true) {
            $platform->isNodifi() && filled($group) => match (true) {
                $isForSystemNotification => NotificationThemeData::fromCrm($group->crm),
                default => NotificationThemeData::fromGroup($group),
            },
            ($platform->isIntroducer() || $platform->isCustomerPortal()) && filled($group) => NotificationThemeData::fromGroup($group),
            default => NotificationThemeData::fromPlatform($platform),
        };
    }

    public function forCurrentContext(): NotificationThemeData
    {
        return $this->__invoke(
            platform: Context::get('platform'),
            group: Context::get('platform-group'),
        );
    }

    public function forUser(
        User $user,
        bool $isForSystemNotification = false,
    ): NotificationThemeData {
        $platform = Platform::firstWhere('name', $user->platform)
            ?: Platform::firstWhere('name', EnumsPlatform::Nodifi);

        $group = $platform?->isIntroducer()
            ? $user->defaultGroup?->destinationGroup
            : $user->defaultGroup;

        return $this->__invoke(
            platform: $platform,
            group: $group,
            isForSystemNotification: $isForSystemNotification,
        );
    }

    public function forSystemNotification(User $user): NotificationThemeData
    {
        return $this->forUser(
            user: $user,
            isForSystemNotification: true,
        );
    }

    public function forClientNotification(User $user): NotificationThemeData
    {
        return $this->forUser(
            user: $user,
            isForSystemNotification: false,
        );
    }
}
