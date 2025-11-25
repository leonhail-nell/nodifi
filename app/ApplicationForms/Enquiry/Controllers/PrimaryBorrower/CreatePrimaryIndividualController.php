<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\Data\Responses\PersonData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryIndividual;
use App\ApplicationForms\Enquiry\Requests\CreateOrUpdatePrimaryIndividualRequest;
use App\ApplicationForms\RoleTree\Events\RootIndividualAddedToRoleTree;
use App\ApplicationForms\RoleTree\Events\RootPersonAddedToRoleTree;
use App\Models\Application\Application;

final readonly class CreatePrimaryIndividualController
{
    public function __invoke(
        CreateOrUpdatePrimaryIndividualRequest $request,
        Application $application,
        CreateOrUpdatePrimaryIndividual $createPrimaryIndividual,
    ) {
        $person = $createPrimaryIndividual->__invoke(
            application: $application,
            personData: UpdatePersonData::fromCreatePersonRequest($request),
            addressData: UpdateAddressData::fromPersonalDetailsRequest($request),
        );

        throw_if(
            is_null($parentPart = $person->parentParts->first()),
        );

        RootIndividualAddedToRoleTree::dispatch($application, $parentPart);

        return PersonData::fromPerson($person);
    }
}
