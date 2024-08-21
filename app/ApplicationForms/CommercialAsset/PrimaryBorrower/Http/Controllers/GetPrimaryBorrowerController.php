<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialAsset\PrimaryBorrower\Http\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Illuminate\Http\Response as HttpResponse;

class GetPrimaryBorrowerController extends Controller
{
    #[Attributes\Operation('Get Primary Borrower')]
    #[Attributes\Tag(ApiGroup::ApplicationFormsCommercialAsset->value)]
    #[Attributes\Response(BusinessData::class)]
    public function __invoke(
        Application $application,
    ) {
        $primaryBorrower = $application->businesses->filter->isPrimaryBusiness()->first();

        abort_unless(
            filled($primaryBorrower),
            HttpResponse::HTTP_NOT_FOUND
        );

        return BusinessData::fromBusiness($primaryBorrower);
    }
}
