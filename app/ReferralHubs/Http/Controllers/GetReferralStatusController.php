<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\RequestHeader;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\ReferralHubs\Http\Requests\GetReferralStatusRequest;
use App\ReferralHubs\Http\Responses\GetReferralStatusResponse;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Dedoc\Scramble\Attributes\PathParameter;
use Illuminate\Support\Facades\Gate;

#[Group('Asset Finance Exchange API')]
final class GetReferralStatusController extends Controller
{
    #[
        HeaderParameter(
            name: RequestHeader::NodifiGroupId->value,
            description: 'The Nodifi group the application will be assigned to.',
            required: true,
            type: 'integer',
            example: 1032149329925259264
        ),
        HeaderParameter(
            name: RequestHeader::NodifiUserId->value,
            description: 'The Nodifi user the application will be assigned to.',
            required: true,
            type: 'integer',
            example: 1032149333775630336
        ),
        PathParameter(
            name: 'referral',
            description: 'Referral guid from create referral response',
            type: 'string',
            format: 'guid',
            required: true,
            example: '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98'
        )
    ]
    public function __invoke(
        GetReferralStatusRequest $request,
        Application $referral,
    ) {
        Gate::forUser($request->referrer())
            ->authorize('view', $referral);

        return GetReferralStatusResponse::make($referral);
    }
}
