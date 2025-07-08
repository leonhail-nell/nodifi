<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Support\Facades\Date;

class PrivacyDisclosureObserver
{
    public function creating(PrivacyDisclosure $privacyDisclosure): void
    {
        $privacyDisclosure->status ??= PrivacyDisclosureStatus::Current;
        $privacyDisclosure->expires_at ??= Date::today()->addDays(PrivacyDisclosure::EXPIRATION_DAYS);
    }
}
