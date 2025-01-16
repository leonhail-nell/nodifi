<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Documents\Jobs\CreateLevinFileNoteJob;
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

    public function saved(PrivacyDisclosure $privacyDisclosure): void
    {
        if ($privacyDisclosure->isDirty('sent_at') && filled($privacyDisclosure->sent_at)) {
            CreateLevinFileNoteJob::dispatch($privacyDisclosure);
        }
    }
}
