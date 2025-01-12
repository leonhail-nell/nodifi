<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialAsset\PrimaryBorrower\Http\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryBorrower;
use App\ApplicationForms\Enquiry\Requests\CreatePrimaryBorrowerRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;

class CreatePrimaryBorrowerController extends Controller
{
    public function __invoke(
        CreatePrimaryBorrowerRequest $request,
        Application $application,
        CreateOrUpdatePrimaryBorrower $createPrimaryBorrower,
    ) {
        return BusinessData::from(
            $createPrimaryBorrower(
                $request,
                $application,
                $request->input('selectExisting')
                    ? Business::firstWhere('id', $request->input('businessId'))
                    : null
            )
        );
    }
}
