<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryIndividual;
use App\ApplicationForms\Enquiry\Data\Responses\PersonalDetailsData;
use App\ApplicationForms\Enquiry\Requests\CreateOrUpdatePrimaryIndividualRequest;
use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Models\Application\Application;

final readonly class CreatePrimaryIndividualController
{
    public function __invoke(
        CreateOrUpdatePrimaryIndividualRequest $request,
        Application $application,
        CreateOrUpdatePrimaryIndividual $createPrimaryIndividual,
        CreateEntityScorecard $createEntityScorecard,
    ) {
        $person = $createPrimaryIndividual->__invoke(
            application: $application,
            personData: UpdatePersonData::fromCreatePersonRequest($request),
            addressData: UpdateAddressData::fromPersonalDetailsRequest($request),
        );

        $createEntityScorecard->__invoke($person);

        return PersonalDetailsData::fromPerson($person);
    }
}
