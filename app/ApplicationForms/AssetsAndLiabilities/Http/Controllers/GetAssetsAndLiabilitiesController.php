<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetAssetsAndLiabilitiesController
{
    #[Operation('Get Assets and Liabilities')]
    #[Tag(ApiGroup::ApplicationFormsAssetsAndLiabilities->value)]
    #[Response(IndexData::class)]
    public function __invoke(
        Application $application,
    ) {
        return IndexData::fromApplication($application);
    }
}
