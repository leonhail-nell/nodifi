<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Actions;

use App\ApplicationForms\Actions\SaveAddressForOccupancy;
use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\Actions\SavePersonForApplication;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\Enquiry\Requests\UpdateKeyContactRequest;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class CreateOrUpdateKeyContact
{
    public function __construct(
        private SaveAddressForOccupancy $saveAddress,
        private SaveOccupancyForPerson $saveOccupancy,
        private SavePersonForApplication $savePerson,
    ) {
    }

    public function __invoke(
        UpdateKeyContactRequest $request,
        Application $application,
        Person $person = null,
        Occupancy $occupancy = null,
    ): Person {
        throw_unless(
            is_null($person) || $person->application?->is($application),
            ApplicationException::personNotAssociated($application)
        );

        if ($request->boolean('selectExisting')) {
            $person = Person::findOrFail($request->input('personId'));
        }

        $person = $this->savePerson->__invoke(
            $application,
            UpdatePersonData::from($request),
            $person
        );

        $occupancy = $this->saveOccupancy->__invoke(
            occupancy: $occupancy,
            person: $person,
            application: $application,
            occupancyData: UpdateOccupancyData::defaultOptional([
                'occupancy_situation' => OccupancySituation::current()->value,
            ])
        );

        $this->saveAddress->__invoke(
            $occupancy,
            UpdateAddressData::from($request)
        );

        if (! $person->isKeyContact()) {
            AddApplicationPart::make($application)
                ->add($person)
                ->toLoan()
                ->as(Kinds\Part::keyContact())
                ->save();
        }

        return $person->refresh();
    }
}
