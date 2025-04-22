<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Enablement\Data\Responses\LoanDetailsData;
use App\Models\Application\Application;

class GetLoanDetailsController
{
    public function __invoke(
        Application $application,
        CalculateStructuredPayments $calculateStructuredPayments,
    ): LoanDetailsData {
        return LoanDetailsData::fromLoan(
            $application->loan,
            $calculateStructuredPayments,
        );
    }
}
