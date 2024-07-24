<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\InvestmentPropertyFormData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetInvestmentPropertyController
{
    #[Operation('Get Investment Property')]
    #[Tag(ApiGroup::ApplicationFormsAssetsAndLiabilities->value)]
    #[Response(InvestmentPropertyFormData::class)]
    public function __invoke(
        Application $application,
        Asset $asset,
    ) {
        return InvestmentPropertyFormData::fromAsset($asset);
    }
}
