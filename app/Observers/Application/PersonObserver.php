<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Person;

class PersonObserver
{
    public function updated(Person $person): void
    {
        $changed = $person->getDirty();

        if (isset($changed['mobile_phone']) || isset($changed['other_phone'])) {
            $changed['phone'] = isset($changed['mobile_phone']) ? $changed['mobile_phone'] : $changed['other_phone'];
        }

        if ($person->privacyDisclosure?->willBeVoid($changed)) {
            $person->privacyDisclosure->void();
        }

        if ($person->brokerAcknowledgement?->willBeVoid($changed)) {
            $person->brokerAcknowledgement->void();
        }
    }
}
