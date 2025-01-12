<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryBorrower;
use App\ApplicationForms\Enquiry\Requests\CreatePrimaryBorrowerRequest;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\Response as HttpResponse;

class CreatePrimaryBorrowerController extends Controller
{
    public function __invoke(
        CreatePrimaryBorrowerRequest $request,
        Application $application,
        CreateOrUpdatePrimaryBorrower $createPrimaryBorrower,
    ) {
        $business = $createPrimaryBorrower(
            $request,
            $application,
        );

        BusinessAddedToRoleTree::dispatch($application, $business->parentParts->first());

        return response(
            BusinessData::from($business),
            HttpResponse::HTTP_CREATED
        );
    }
}
