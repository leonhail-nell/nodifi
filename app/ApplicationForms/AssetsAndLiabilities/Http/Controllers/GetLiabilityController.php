<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\LiabilityFormData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetLiabilityController
{
    #[Operation('Get Liability')]
    #[Tag(ApiGroup::ApplicationFormsAssetsAndLiabilities->value)]
    #[Response(LiabilityFormData::class)]
    public function __invoke(
        Application $application,
        Liability $liability,
    ) {
        return LiabilityFormData::fromLiability($liability);
    }
}
