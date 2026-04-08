<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\SystemNotificationData;
use App\Models\SystemNotification;
use Illuminate\Support\Collection;

class GetSystemNotificationsController
{
    /** @return Collection<int, SystemNotificationData> */
    public function __invoke(): Collection
    {
        return SystemNotification::active()
            ->orderBy('created_at')
            ->get()
            ->map(SystemNotificationData::fromSystemNotification(...));
    }
}
