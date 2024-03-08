<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\CommercialLenderData;
use App\Enums\LenderFeature;
use App\Http\Controllers\Controller;
use App\Models\Application\Lender;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetCommercialLendersController extends Controller
{
    #[Operation('Get Commercial Lenders')]
    #[Tag('Application Steps')]
    #[Response(CommercialLenderData::class, isCollection: true)]
    public function __invoke()
    {
        return CommercialLenderData::collection(
            Lender::query()->supportsAny([
                LenderFeature::CommercialSecured,
                LenderFeature::CommercialUnsecured,
            ])->get()
        );
    }
}
