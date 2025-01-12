<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Actions\UpdateCommercialEnquiry;
use App\ApplicationForms\Enquiry\Data\Responses\EnquiryData;
use App\ApplicationForms\Enquiry\Requests\UpdateEnquiryRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;

class UpdateEnquiryController extends Controller
{
    public function __invoke(
        UpdateEnquiryRequest $request,
        Application $application,
        UpdateCommercialEnquiry $updateCommercialEnquiry,
    ) {
        return EnquiryData::from(
            $updateCommercialEnquiry(
                $request,
                $application
            )
        );
    }
}
