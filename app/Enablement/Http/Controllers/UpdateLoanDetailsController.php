<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\UpdateLoanDetails;
use App\Enablement\Data\Responses\LoanDetailsData;
use App\Enablement\Data\UpdateLoanDetailsData;
use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Models\Application\Application;

class UpdateLoanDetailsController
{
    public function __invoke(
        UpdateLoanDetailsRequest $request,
        Application $application,
        UpdateLoanDetails $updateLoanDetails,
    ): LoanDetailsData {
        return LoanDetailsData::fromLoan($updateLoanDetails->__invoke(
            $application,
            UpdateLoanDetailsData::fromUpdateLoanDetailsRequest($request),
        ));
    }
}
