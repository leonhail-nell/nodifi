<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Enablement\Data\Responses\CalculatedLoanDetailsData;
use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Models\Application\Application;

class CalculateLoanDetailsController
{
    public function __invoke(
        UpdateLoanDetailsRequest $request,
        Application $application,
        CalculateStructuredPayments $calculate,
    ) {
        return response(CalculatedLoanDetailsData::fromRequest(
            $request,
            $application,
            $calculate,
        )->toArray());
    }
}
