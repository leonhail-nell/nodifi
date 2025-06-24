<?php

declare(strict_types=1);

namespace App\Actions\Notifications;

use App\Data\NotificationThemeData;
use App\Models\Application\Group;
use App\Models\Application\Platform;
use Context;
use RuntimeException;

class ResolveNotificationThemeAction
{
    private ?Platform $platform;
    private ?Group $group;

    public function __construct() {
        $this->platform = Context::get('platform');
        $this->group = Context::get('platform-group');
    }

    public function __invoke(): NotificationThemeData
    {
        throw_if(
            is_null($this->platform),
            new RuntimeException('Platform context is not set.')
        );

        throw_if(
            $this->platform->isIntroducer() && is_null($this->group),
            new RuntimeException('Group context is required for Introducer portal platform.')
        );

        return match (true) {
            $this->platform->isIntroducer() && $this->group => NotificationThemeData::fromGroup($this->group),
            default => NotificationThemeData::fromPlatform($this->platform)
        };
    }
}
