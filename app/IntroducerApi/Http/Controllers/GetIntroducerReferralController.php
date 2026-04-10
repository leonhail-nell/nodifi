<?php

declare(strict_types=1);

namespace App\IntroducerApi\Http\Controllers;

use App\Enums\RequestHeader;
use App\Http\Controllers\Controller;
use App\IntroducerApi\Http\Requests\GetIntroducerReferralRequest;
use App\IntroducerApi\Http\Responses\ReferralResponse;
use App\Models\Application\Application;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Dedoc\Scramble\Attributes\PathParameter;

#[Group('Referrals')]
final class GetIntroducerReferralController extends Controller
{
    /**
     * Get Referral
     *
     * Retrieve the current status and details of a referral.
     */
    #[
        HeaderParameter(
            name: RequestHeader::NodifiGroupId->value,
            description: 'The introducer group identifier.',
            required: true,
            type: 'integer',
            example: 1032149329925259264
        ),
        HeaderParameter(
            name: RequestHeader::NodifiUserId->value,
            description: 'The introducer user requesting the referral.',
            required: true,
            type: 'integer',
            example: 1032149333775630336
        ),
        PathParameter(
            name: 'referral',
            description: 'Referral guid from create referral response',
            required: true,
            type: 'string',
            format: 'guid',
            example: '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98'
        )
    ]
    public function __invoke(
        GetIntroducerReferralRequest $request,
        Application $referral,
    ) {
        return ReferralResponse::make($referral);
    }
}
