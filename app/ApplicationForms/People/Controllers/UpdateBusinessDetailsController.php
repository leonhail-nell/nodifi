<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\People\Actions\UpdateBusinessDetails;
use App\ApplicationForms\People\Data\Responses\BusinessDetailsData;
use App\ApplicationForms\People\Data\Responses\PersonData;
use App\ApplicationForms\People\Requests\UpdateBusinessDetailsRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class UpdateBusinessDetailsController
{
    public function __invoke(
        UpdateBusinessDetailsRequest $request,
        Application $application,
        Person $person,
        UpdateBusinessDetails $updateBusinessDetails,
    ) {
        return BusinessDetailsData::fromPerson($updateBusinessDetails->__invoke(
            $person,
            UpdatePersonData::fromUpdateBusinessDetailsRequest($request),
            UpdateAddressData::fromUpdateAddressRequest($request),
        ));
    }
}
