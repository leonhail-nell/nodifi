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
        $referralHub = match (true) {
            $request->has('referredById') && $request->has('groupId') => $request->user()->defaultGroup?->referralHub,
            default => ReferralHub::find($request->input('referralHubId')),
        };

        throw_if(
            is_null($referralHub?->group) || $referralHub->group->groupAppManagers()->isEmpty(),
            new RuntimeException('Referral hub does not have any group app managers.')
        );

        return ReferralData::fromApplication(
            $createReferral(
                Referral::fromCreateReferralRequest($request, $referralHub)
            )
        );
    }
}
