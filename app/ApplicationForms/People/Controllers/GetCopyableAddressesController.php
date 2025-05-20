<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetCopyableAddressesController
{
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return OccupancyData::collection(
            $application
                ->load('addresses.occupancies')
                ->addresses
                ->filter(fn ($address) => ! $address->occupancies->contains('person_id', $person->id))
                ->map(fn ($address) => $address->occupancies->first())
                ->filter()
                ->values()
        );
    }
}
