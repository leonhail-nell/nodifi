<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexApplicantData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetBusinessAssetsAndLiabilitiesController
{
    #[Operation('Get Business Assets and Liabilities')]
    #[Tag(ApiGroup::ApplicationFormsAssetsAndLiabilities->value)]
    #[Response(IndexApplicantData::class)]
    public function __invoke(
        Application $application,
        Business $business,
    ) {
        return IndexApplicantData::fromBusiness($business);
    }
}
