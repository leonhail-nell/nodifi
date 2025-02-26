<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\UpdatePayoutDetails;
use App\Enablement\Data\Responses\PayoutData;
use App\Enablement\Http\Requests\UpdatePayoutDetailsRequest;
use App\Models\Application\Application;

class UpdatePayoutDetailsController
{
    public function __invoke(
        UpdatePayoutDetailsRequest $request,
        Application $application,
        UpdatePayoutDetails $updatePayoutDetails,
    ): PayoutData {
        return PayoutData::fromLoan(
            $updatePayoutDetails(
                loan: $application->loan()->firstOrFail(),
                payout: PayoutData::fromUpdatePayoutDetailsRequest($request),
            )
        );
    }
}
