<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Actions\Referral\CreateReferral;
use App\Data\Referral\ReferralData;
use App\Enums\RequestHeader;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Http\Requests\CreateReferralRequest;
use App\ReferralHubs\Http\Responses\CreateReferralResponse;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Illuminate\Validation\ValidationException;

#[Group('Asset Finance Exchange API')]
final class CreateReferralController extends Controller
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
    ]
    public function __invoke(
        CreateReferralRequest $request,
        CreateReferral $createReferral,
    ) {
        $referrer = $request->referrer();

        throw_unless(
            ReferralHubAgreement::active()->forHubAndGroup(
                ReferralHub::whereKey($request->input('referral_hub_id'))->firstOrFail(),
                $request->group(),
            )->exists(),
            ValidationException::withMessages([
                'referral_hub_id' => 'The referral hub selected does not have an active agreement with your group',
            ]),
        );

        return CreateReferralResponse::make($createReferral(
            ReferralData::fromHubCreateReferralRequest($request, $referrer),
        ));
    }
}
