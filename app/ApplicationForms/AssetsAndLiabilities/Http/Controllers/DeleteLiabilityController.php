<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\AccessLiabilityRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class DeleteLiabilityController
{
    #[Operation('Delete Liability')]
    #[Tag(ApiGroup::AssetsAndLiabilities->value)]
    #[OpenApiResponse(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        AccessLiabilityRequest $request,
        Application $application,
        Liability $liability,
    ) {
        $liability->expenses()->delete();

        $liability->delete();

        return response()->noContent();
    }
}
