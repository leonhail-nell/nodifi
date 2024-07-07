<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveLiability;
use App\ApplicationForms\AssetsAndLiabilities\Data\Forms\LiabilityFormData;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\MutateLiabilityRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class CreateLiabilityController
{
    #[Operation('Create Liability')]
    #[Tag(ApiGroup::AssetsAndLiabilities->value)]
    #[Request(MutateLiabilityRequest::class)]
    #[OpenApiResponse(LiabilityFormData::class, status: Response::HTTP_CREATED)]
    public function __invoke(
        MutateLiabilityRequest $request,
        Application $application,
        SaveLiability $saveLiability,
    ) {
        return LiabilityFormData::fromLiability($saveLiability(
            application: $application,
            data: $request->asDto(),
        ));
    }
}
