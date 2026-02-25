<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;

class SavePersonFromIndividual
{
    public function __invoke(
        Individual $individual,
        Application $application,
        ?Person $person = null,
    ): Person {
        $person ??= Person::forceCreate([
            'application_id' => $application->id,
        ]);

        $person->forceFill([
            'kind_id' => Kinds\Person::individual()->value,
            'individual_id' => $individual->id,
            'first_name' => $individual->first_name,
            'middle_name' => $individual->middle_name,
            'last_name' => $individual->last_name,
            'email' => $individual->email,
            'mobile_phone' => $individual->phone?->value(),
            'date_of_birth' => $individual->date_of_birth,
            'abn' => $individual->abn,
            'abn_registration_date' => $individual->abn_registration_date,
            'gst_registration_date' => $individual->gst_registration_date,
        ])->save();

        if ($individual->residentialAddress) {
            $existing = $person
                ->occupancies
                ->first(fn ($occupancy) => $occupancy->isCurrent()
                    && $occupancy->address?->fullAddress() === $individual->residentialAddress->fullAddress()
                );

            $occupancy = tap($existing ?: $person->occupancies()->create())->update([
                'occupancy_situation' => Values\OccupancySituation::current()->value,
            ]);

            $occupancy->address()->associate(Address::forceCreate([
                'application_id' => $application->id,
                'street_number' => $individual->residentialAddress->street_number,
                'street_name' => $individual->residentialAddress->street_name,
                'street_type' => $individual->residentialAddress->street_type,
                'suburb' => $individual->residentialAddress->suburb,
                'state' => $individual->residentialAddress->state,
                'postcode' => $individual->residentialAddress->postcode,
                'country' => $individual->residentialAddress->country,
            ]))->save();
        }

        return $person->refresh();
    }
}
