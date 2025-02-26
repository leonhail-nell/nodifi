<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\PayoutData;
use App\Models\Application\Application;

class GetPayoutDetailsController
{
    public function __invoke(
        Application $application,
    ): PayoutData {
        return PayoutData::fromLoan(
            $application->loan()->firstOrFail()
        );
    }
}
