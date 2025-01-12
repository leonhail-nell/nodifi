<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class GetCommercialEntitiesController extends Controller
{
    public function __invoke(Application $application)
    {
        return BusinessData::collection(
            $application->businesses->reject->isPrimaryBusiness()->sortBy('registered_business_name')->values()
        );
    }
}
