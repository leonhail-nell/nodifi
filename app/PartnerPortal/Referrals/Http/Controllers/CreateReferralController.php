<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Actions\Referral\CreateReferral;
use App\Data\Referral\ReferralData as Referral;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\PartnerPortal\Referrals\Http\Requests\CreateReferralRequest;
use RuntimeException;

final class CreateReferralController extends Controller
{
    public function __invoke(
        CreateReferralRequest $request,
        CreateReferral $createReferral,
    ): ReferralData {
        $user = $request->authenticatedUser();

        $referredToGroup = match (true) {
            filled($user->introducerGroup?->destinationGroup) => $user->introducerGroup->destinationGroup,
            $request->has('referredById') && $request->has('groupId') => $request->authenticatedUser()->defaultGroup,
            $request->filled('referralHubId') => ReferralHub::whereKey($request->input('referralHubId'))->first()?->group,
            default => null,
        };

        throw_if(
            is_null($referredToGroup) || $referredToGroup->groupAppManagers()->isEmpty(),
            new RuntimeException('Referred to group does not have any group app managers.')
        );

        return ReferralData::fromApplication(
            $createReferral(
                Referral::fromCreateReferralRequest($request, $referredToGroup),
                $request->file('files'),
            )
        );
    }
}
