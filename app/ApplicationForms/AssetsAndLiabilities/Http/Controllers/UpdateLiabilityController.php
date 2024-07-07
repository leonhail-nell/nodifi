<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveLiability;
use App\ApplicationForms\AssetsAndLiabilities\Data\Forms\LiabilityFormData;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\MutateLiabilityRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;

class UpdateLiabilityController
{
    #[Operation('Update Liability')]
    #[Tag(ApiGroup::AssetsAndLiabilities->value)]
    #[Request(MutateLiabilityRequest::class)]
    #[OpenApiResponse(LiabilityFormData::class)]
    public function __invoke(
        MutateLiabilityRequest $request,
        Application $application,
        Liability $liability,
        SaveLiability $saveLiability,
    ) {
        return LiabilityFormData::fromLiability($saveLiability(
            liability: $liability,
            application: $application,
            data: $request->asDto(),
        ));
    }
}
