<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Bid;

use App\ApplicationForms\Data\Models\UpdateBidData;
use App\Enablement\Http\Requests\Bid\UpdateBidDetailsRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Gate;
use Illuminate\Http\Response;

class UpdateBidDetailsController
{
    #[Attributes\Operation(
        name: 'Update Bid Details',
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(Application $application, UpdateBidDetailsRequest $request)
    {
        Gate::allowIf(
            condition: $application->requiresBid(),
            message: 'Application does not require a bid document.'
        );

        $data = UpdateBidData::fromSaveBidPreferenceRequest($request)->toArray();

        $application->bid
            ? $application->bid()->update($data)
            : $application->bid()->create($data);

        return response()->noContent();
    }
}
