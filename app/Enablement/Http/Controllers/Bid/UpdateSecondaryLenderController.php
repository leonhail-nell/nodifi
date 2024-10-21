<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Bid;

use App\ApplicationForms\Data\Models\UpdateBidLenderData;
use App\Enablement\Http\Requests\Bid\UpdateSecondaryLenderRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\BidLender;
use App\OpenApi\Attributes;
use Gate;
use Illuminate\Http\Response;

class UpdateSecondaryLenderController
{
    #[Attributes\Operation(
        name: 'Update Bid secondary lender',
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(Application $application, UpdateSecondaryLenderRequest $request)
    {
        Gate::allowIf(
            condition: $application->requiresBid(),
            message: 'Application does not require a bid document.'
        );

        /** @var \App\Models\Application\Bid $bid */
        $bid = $application->bid ?: $application->bid()->create();

        $data = UpdateBidLenderData::fromSecondaryLenderRequest($request)->toArray();

        $bid->alternative_lender
            ? $bid->alternative_lender->update($data)
            : $bid->bidLenders()->save(BidLender::make($data));

        return response()->noContent();
    }
}
