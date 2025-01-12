<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveOwnerOccupiedProperty;
use App\ApplicationForms\AssetsAndLiabilities\Concerns\GetsAssignedParties;
use App\ApplicationForms\AssetsAndLiabilities\Data\LiabilityWithData;
use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\OwnerOccupiedPropertyFormData;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveOwnerOccupiedPropertyRequest;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\Models\Application\Application;
use App\Models\Application\Asset;

class UpdateOwnerOccupiedPropertyController
{
    use GetsAssignedParties;

    public function __invoke(
        SaveOwnerOccupiedPropertyRequest $request,
        Application $application,
        Asset $asset,
        SaveOwnerOccupiedProperty $saveOwnerOccupiedProperty,
    ) {
        return OwnerOccupiedPropertyFormData::fromAsset($saveOwnerOccupiedProperty(
            asset: $asset,
            assetData: UpdateAssetData::fromSavePropertyRequest($request),
            liabilityData: LiabilityWithData::fromSavePropertyRequest($request),
            addressData: UpdateAddressData::fromUpdateAddressRequest($request),
            application: $application,
            parties: $this->parties(
                $request->input('assignedToKind'),
                $request->input('assignedTo')
            ),
            ownedOutright: $request->boolean('ownedOutright'),
        ));
    }
}
