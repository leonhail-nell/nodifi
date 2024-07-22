<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\OwnerOccupiedPropertyFormData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetOwnerOccupiedPropertyController
{
    #[Operation('Get Owner Occupied Property')]
    #[Tag(ApiGroup::ApplicationFormsAssetsAndLiabilities->value)]
    #[Response(OwnerOccupiedPropertyFormData::class)]
    public function __invoke(
        Application $application,
        Asset $asset,
    ) {
        return OwnerOccupiedPropertyFormData::fromAsset($asset);
    }
}
