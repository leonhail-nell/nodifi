<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Actions\Referral\CreateReferral;
use App\Data\Referral\ReferralData;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Http\Requests\CreateReferralRequest;
use App\ReferralHubs\Http\Responses\CreateReferralResponse;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Validation\ValidationException;

#[Group('Asset Finance Exchange API')]
final class CreateReferralController extends Controller
{
    public function __invoke(
        CreateReferralRequest $request,
        CreateReferral $createReferral,
    ) {
        $referrer = $request->authenticatedUser();

        throw_unless(
            filled($referrer->defaultGroup),
            ValidationException::withMessages([
                'default_group_id' => 'Your account requires a default group to be set',
            ]),
        );

        throw_unless(
            ReferralHubAgreement::active()->forHubAndGroup(
                ReferralHub::whereKey($request->input('referral_hub_id'))->firstOrFail(),
                $referrer->defaultGroup,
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
