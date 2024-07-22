<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetPrimaryBorrowerController extends Controller
{
    #[Operation('Get Primary Borrower')]
    #[Tag(ApiGroup::ApplicationFormsEnquiry->value)]
    #[Response(BusinessData::class)]
    public function __invoke(Application $application, Business $business)
    {
        return BusinessData::from($business);
    }
}
