<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Documents\Actions\VoidDocument;
use App\Models\Application\Person;

class PersonObserver
{
    public function __construct(
        private readonly VoidDocument $voidDocument,
    ) {}

    public function updated(Person $person): void
    {
        $changed = $person->getDirty();

        if (isset($changed['mobile_phone']) || isset($changed['other_phone'])) {
            $changed['phone'] = isset($changed['mobile_phone']) ? $changed['mobile_phone'] : $changed['other_phone'];
        }

        if ($person->privacyDisclosure?->willBeVoid($changed)) {
            $person->privacyDisclosure->void();
        }

        if ($person->application && $person->brokerAcknowledgement?->willBeVoid($changed)) {
            $this->voidDocument->__invoke($person->application);
        }
    }
}
