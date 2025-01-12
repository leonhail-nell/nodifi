<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\EnquiryData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class GetEnquiryController extends Controller
{
    public function __invoke(Application $application)
    {
        return EnquiryData::from($application);
    }
}
