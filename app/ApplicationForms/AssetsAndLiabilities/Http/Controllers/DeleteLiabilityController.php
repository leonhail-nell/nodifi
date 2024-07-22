<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class DeleteLiabilityController
{
    #[Operation('Delete Liability')]
    #[Tag(ApiGroup::ApplicationFormsAssetsAndLiabilities->value)]
    #[OpenApiResponse(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        Application $application,
        Liability $liability,
    ) {
        $financialObject = FinancialObject::from($liability);

        $financialObject->asset?->delete();
        $financialObject->income?->delete();
        $financialObject->liabilities->each->delete();
        $financialObject->expenses->each->delete();

        return response()->noContent();
    }
}
