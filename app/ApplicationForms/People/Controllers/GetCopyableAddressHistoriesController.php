<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetCopyableAddressHistoriesController
{
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return PersonData::collection(
            $application
                ->load('people.occupancies')
                ->people
                ->reject->is($person)
                ->reject(fn ($person) => $person->occupancies->isEmpty())
                ->values()
        );
    }
}
