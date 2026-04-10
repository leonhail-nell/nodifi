<?php

declare(strict_types=1);

namespace App\IntroducerApi\Http\Controllers;

use App\Actions\Referral\CreateReferral;
use App\Data\Referral\ReferralData;
use App\Enums\RequestHeader;
use App\Http\Controllers\Controller;
use App\IntroducerApi\Http\Requests\CreateIntroducerReferralRequest;
use App\IntroducerApi\Http\Responses\ReferralResponse;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Illuminate\Validation\ValidationException;

#[Group('Referrals')]
final class CreateIntroducerReferralController extends Controller
{
    /**
     * Create Referral
     *
     * Submit a new referral to your configured destination broker group.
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
            description: 'The introducer user submitting the referral.',
            required: true,
            type: 'integer',
            example: 1032149333775630336
        ),
    ]
    public function __invoke(
        CreateIntroducerReferralRequest $request,
        CreateReferral $createReferral,
    ) {
        $referrer = $request->referrer();
        $destinationGroup = $referrer->introducerGroup?->destinationGroup;

        throw_unless(
            $destinationGroup && $destinationGroup->groupAppManagers()->isNotEmpty(),
            ValidationException::withMessages([
                'group' => 'Your introducer group does not have a configured destination broker group.',
            ]),
        );

        return ReferralResponse::make($createReferral(
            ReferralData::fromCreateIntroducerReferralRequest($request)
                ->fromIntroducer($referrer)
                ->toGroup($destinationGroup),
        ));
    }
}
