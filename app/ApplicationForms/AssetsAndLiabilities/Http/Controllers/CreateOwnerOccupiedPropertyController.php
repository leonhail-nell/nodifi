<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveOwnerOccupiedProperty;
use App\ApplicationForms\AssetsAndLiabilities\Data\LiabilityWithData;
use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\OwnerOccupiedPropertyFormData;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveOwnerOccupiedPropertyRequest;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class CreateOwnerOccupiedPropertyController
{
    #[Operation('Create Owner Occupied Property')]
    #[Tag(ApiGroup::ApplicationFormsAssetsAndLiabilities->value)]
    #[Request(SaveOwnerOccupiedPropertyRequest::class)]
    #[OpenApiResponse(OwnerOccupiedPropertyFormData::class, status: Response::HTTP_CREATED)]
    public function __invoke(
        SaveOwnerOccupiedPropertyRequest $request,
        Application $application,
        SaveOwnerOccupiedProperty $saveOwnerOccupiedProperty,
    ) {
        return OwnerOccupiedPropertyFormData::fromAsset($saveOwnerOccupiedProperty(
            assetData: UpdateAssetData::fromSaveOwnerOccupiedPropertyRequest($request),
            liabilityData: LiabilityWithData::fromSaveOwnerOccupiedPropertyRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application,
            people: Person::find($request->input('assignedTo')),
            ownedOutright: $request->boolean('ownedOutright'),
        ));
    }
}
