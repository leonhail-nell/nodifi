<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Actions\UpdateCommercialEnquiry;
use App\ApplicationForms\Enquiry\Data\Responses\EnquiryData;
use App\ApplicationForms\Enquiry\Requests\UpdateEnquiryRequest;
use App\ApplicationForms\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class UpdateEnquiryController extends Controller
{
    #[Operation('Update Enquiry Step')]
    #[Tag(ApiGroup::Enquiry->value)]
    #[Response(EnquiryData::class)]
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
