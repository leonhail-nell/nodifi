<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\EnquiryData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetEnquiryController extends Controller
{
    #[Operation('Get Enquiry Step')]
    #[Tag('Application Steps')]
    #[Response(EnquiryData::class)]
    public function __invoke(Application $application)
    {
        $this->authorize('view', $application);

        return EnquiryData::from($application);
    }
}
