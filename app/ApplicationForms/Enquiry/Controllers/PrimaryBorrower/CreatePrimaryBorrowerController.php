<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryBorrower;
use App\ApplicationForms\Enquiry\Requests\UpdatePrimaryBorrowerRequest;
use App\ApplicationForms\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class CreatePrimaryBorrowerController extends Controller
{
    #[Operation('Create Primary Borrower')]
    #[Tag(ApiGroup::Enquiry->value)]
    #[Request(UpdatePrimaryBorrowerRequest::class)]
    #[Response(BusinessData::class, status: HttpResponse::HTTP_CREATED)]
    public function __invoke(
        UpdatePrimaryBorrowerRequest $request,
        Application $application,
        CreateOrUpdatePrimaryBorrower $createPrimaryBorrower,
    ) {
        return response(
            BusinessData::from($createPrimaryBorrower(
                $request,
                $application,
            )),
            HttpResponse::HTTP_CREATED
        );
    }
}
