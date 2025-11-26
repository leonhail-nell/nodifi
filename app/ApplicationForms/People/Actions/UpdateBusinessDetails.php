<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Actions;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\Models\Application\Address;
use App\Models\Application\Person;

final readonly class UpdateBusinessDetails
{
    public function __invoke(
        Person $person,
        UpdatePersonData $personData,
        UpdateAddressData $addressData,
    ): Person {
        $person->update($personData->toArray());

        if (is_null($person->primaryBusinessLocation)) {
            $person->primaryBusinessLocation()->associate(Address::create($addressData->toArray()))->save();
        } else {
            $person->primaryBusinessLocation->update($addressData->toArray());
        }

        return $person->refresh();
    }
}
