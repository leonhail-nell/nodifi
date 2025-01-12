<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;

class GetPrimaryBorrowerController extends Controller
{
    public function __invoke(Application $application, Business $business)
    {
        return BusinessData::from($business);
    }
}
