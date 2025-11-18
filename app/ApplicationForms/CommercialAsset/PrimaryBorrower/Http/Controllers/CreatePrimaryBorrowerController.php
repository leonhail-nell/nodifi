<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialAsset\PrimaryBorrower\Http\Controllers;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryEntity;
use App\ApplicationForms\Enquiry\Requests\CreatePrimaryEntityRequest;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Illuminate\Http\Response;

class CreatePrimaryBorrowerController extends Controller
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
            business: $request->boolean('selectExisting')
                ? Business::firstWhere('id', $request->input('businessId'))
                : null,
            kindId: $request->input('kindId'),
        );

        abort_if(is_null($business->parentParts->first()), Response::HTTP_NOT_FOUND, 'A business must be attached to the role tree');

        BusinessAddedToRoleTree::dispatch($application, $business->parentParts->first());

        return BusinessData::from($business);
    }
}
