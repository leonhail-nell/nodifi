<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;

class SaveOccupancyForPerson
{
    public function __invoke(
        Person $person,
        Application $application,
        UpdateOccupancyData $occupancyData,
        ?Occupancy $occupancy = null,
    ): Occupancy {
        $occupancy ??= Occupancy::create();
        $occupancy
            ->person()->associate($person)
            ->application()->associate($application);

        $occupancy->fill($occupancyData->toArray());

        if ($occupancy->isCurrent()) {
            $occupancy->fill([
                'end_date' => null,
            ]);
        }

        return tap($occupancy)
            ->save()
            ->refresh();
    }
}
