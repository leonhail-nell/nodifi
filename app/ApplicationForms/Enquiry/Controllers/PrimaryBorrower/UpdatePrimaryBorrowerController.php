<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enquiry\Actions\CreateOrUpdatePrimaryBorrower;
use App\ApplicationForms\Enquiry\Requests\UpdatePrimaryBorrowerRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;

class UpdatePrimaryBorrowerController extends Controller
{
    public function __invoke(
        UpdatePrimaryBorrowerRequest $request,
        Application $application,
        Business $business,
        CreateOrUpdatePrimaryBorrower $updatePrimaryBorrower,
    ) {
        return BusinessData::from($updatePrimaryBorrower(
            $request,
            $application,
            $business
        ));
    }
}
