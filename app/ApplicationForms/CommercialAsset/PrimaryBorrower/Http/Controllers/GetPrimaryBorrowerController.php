<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialAsset\PrimaryBorrower\Http\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\Response as HttpResponse;

class GetPrimaryBorrowerController extends Controller
{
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
