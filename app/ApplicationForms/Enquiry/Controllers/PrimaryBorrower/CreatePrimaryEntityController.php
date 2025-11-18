<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryEntity;
use App\ApplicationForms\Enquiry\Requests\CreatePrimaryEntityRequest;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Models\Application\Application;

final readonly class CreatePrimaryEntityController
{
    public function __invoke(
        CreatePrimaryEntityRequest $request,
        Application $application,
        CreateOrUpdatePrimaryEntity $createPrimaryEntity,
    ) {
        $business = $createPrimaryEntity->__invoke(
            businessData: UpdateBusinessData::fromCreateBusinessRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application,
            kindId: $request->input('kindId'),
        );

        throw_if(
            is_null($parentPart = $business->parentParts->first()),
        );

        BusinessAddedToRoleTree::dispatch($application, $parentPart);

        return BusinessData::fromBusiness($business);
    }
}
