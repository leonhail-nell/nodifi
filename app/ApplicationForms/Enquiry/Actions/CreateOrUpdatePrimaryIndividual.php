<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Actions;

use App\ApplicationForms\Actions\SaveAddressForOccupancy;
use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\Actions\SavePersonForApplication;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Validation\ValidationException;

final readonly class CreateOrUpdatePrimaryIndividual
{
    public function __construct(
        private SaveAddressForOccupancy $saveAddress,
        private SaveOccupancyForPerson $saveOccupancy,
        private SavePersonForApplication $savePerson,
    ) {}

    public function __invoke(
        UpdatePersonData $personData,
        UpdateAddressData $addressData,
        Application $application,
        ?Person $person = null,
        ?Occupancy $occupancy = null,
    ): Person {
        throw_if(
            filled($person) && $person->isNot($application->primaryApplicant()),
            ApplicationException::personNotAssociated($application)
        );

        throw_if(
            is_null($person) && (filled($application->primaryApplicant()) || filled($application->primaryBusiness())),
            ValidationException::withMessages([
                'primaryBorrower' => 'Application can only have a single primary borrower',
            ])
        );

        $person = $this->savePerson->__invoke(
            $application,
            $personData,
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
            $addressData
        );

        if (! $person->isApplicant()) {
            AddApplicationPart::make($application)
                ->add($person)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();
        }

        return $person->refresh();
    }
}
