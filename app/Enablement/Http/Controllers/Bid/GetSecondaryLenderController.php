<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Bid;

use App\Enablement\Data\Responses\BidSecondaryLenderData;
use App\Models\Application\Application;
use Gate;

class GetSecondaryLenderController
{
    public function __invoke(Application $application)
    {
        Gate::allowIf(
            condition: $application->requiresBid(),
            message: 'Application does not require a bid document.'
        );

        return BidSecondaryLenderData::fromBidLender($application->bid?->alternative_lender);
    }
}
