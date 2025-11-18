<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryEntity;
use App\ApplicationForms\Enquiry\Requests\UpdatePrimaryEntityRequest;
use App\Models\Application\Application;
use App\Models\Application\Business;

final readonly class UpdatePrimaryEntityController
{
    public function __invoke(
        UpdatePrimaryEntityRequest $request,
        Application $application,
        Business $business,
        CreateOrUpdatePrimaryEntity $updatePrimaryEntity,
    ) {
        return BusinessData::fromBusiness($updatePrimaryEntity->__invoke(
            businessData: UpdateBusinessData::fromUpdateBusinessRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application,
            business: $business
        ));
    }
}
