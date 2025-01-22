<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialAsset\PrimaryBorrower\Http\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryBorrower;
use App\ApplicationForms\Enquiry\Requests\CreatePrimaryBorrowerRequest;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Illuminate\Http\Response;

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
            $request->input('selectExisting')
                ? Business::firstWhere('id', $request->input('businessId'))
                : null
        );

        abort_if(is_null($business->parentParts->first()), Response::HTTP_NOT_FOUND, 'A business must be attached to the role tree');

        BusinessAddedToRoleTree::dispatch($application, $business->parentParts->first());

        return BusinessData::from($business);
    }
}
