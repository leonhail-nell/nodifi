<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryIndividual;
use App\ApplicationForms\Enquiry\Data\Responses\PersonalDetailsData;
use App\ApplicationForms\Enquiry\Requests\CreateOrUpdatePrimaryIndividualRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class UpdatePrimaryIndividualController
{
    public function __invoke(
        CreateOrUpdatePrimaryIndividualRequest $request,
        Application $application,
        Person $person,
        CreateOrUpdatePrimaryIndividual $updatePrimaryIndividual,
    ) {
        return PersonalDetailsData::fromPerson($updatePrimaryIndividual->__invoke(
            personData: UpdatePersonData::fromCreatePersonRequest($request),
            addressData: UpdateAddressData::fromPersonalDetailsRequest($request),
            application: $application,
            person: $person,
            occupancy: $person->current_occupancy,
        ));
    }
}
