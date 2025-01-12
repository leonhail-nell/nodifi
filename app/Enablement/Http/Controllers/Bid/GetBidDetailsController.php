<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Bid;

use App\Enablement\Data\Responses\BidDetailsData;
use App\Models\Application\Application;
use Illuminate\Http\Response;

class GetBidDetailsController
{
    public function __invoke(Application $application)
    {
        abort_unless(
            $application->requiresBid(),
            Response::HTTP_FORBIDDEN,
            'Application does not require a bid document.'
        );

        if (! $application->bid) {
            $application->bid()->create();
        }

        return BidDetailsData::fromApplication($application->refresh());
    }
}
