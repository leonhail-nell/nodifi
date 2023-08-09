<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Person;

class PersonObserver
{
    public function updated(Person $person): void
    {
        $changed = $person->getDirty();
        $changed['phone'] = $changed['mobile_phone'] ?? $changed['other_phone'] ?? null;

        if ($person->privacyDisclosure?->willBeVoid($changed)) {
            $person->privacyDisclosure->void();
        }
    }
}
