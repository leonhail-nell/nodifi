<?php

declare(strict_types=1);

namespace App\ApplicationForms\Businesses\Controllers;

use App\ApplicationForms\Actions\DeletePartsForBusiness;
use App\ApplicationForms\Actions\SaveAddressForBusiness;
use App\ApplicationForms\Actions\SaveBusinessForApplication;
use App\ApplicationForms\Businesses\Requests\UpdateBusinessRequest;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\ApplicationForms\Data\Responses\BusinessData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Business as KindsBusiness;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class UpdateBusinessController
{
    #[Operation('Update Business')]
    #[Tag(ApiGroup::ApplicationFormsBusinesses->value)]
    #[Request(UpdateBusinessRequest::class)]
    #[Response(BusinessData::class)]
    public function __invoke(
        UpdateBusinessRequest $request,
        Application $application,
        Business $business,
        SaveBusinessForApplication $saveBusiness,
        SaveAddressForBusiness $saveAddress,
        DeletePartsForBusiness $deleteParts,
    ) {
        $deleteParts(
            business: $business,
            kind: KindsBusiness::tryFrom($request->input('entityType')),
        );

        $saveBusiness(
            business: $business,
            application: $application,
            businessData: UpdateBusinessData::from($request),
        );

        $saveAddress(
            address: $business->current_address,
            business: $business,
            addressData: UpdateAddressData::from($request)
        );

        return BusinessData::from($business->refresh());
    }
}
