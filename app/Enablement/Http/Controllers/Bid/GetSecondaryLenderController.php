<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Bid;

use App\Enablement\Data\Responses\BidSecondaryLenderData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Gate;
use Illuminate\Http\Response;

class GetSecondaryLenderController
{
    #[Attributes\Operation(
        name: 'Get Bid secondary lender',
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(Application $application)
    {
        Gate::allowIf(
            condition: $application->requiresBid(),
            message: 'Application does not require a bid document.'
        );

        return BidSecondaryLenderData::fromBidLender($application->bid?->alternative_lender);
    }
}
