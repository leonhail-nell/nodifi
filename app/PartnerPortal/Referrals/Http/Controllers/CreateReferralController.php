<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Actions\Referral\CreateReferral;
use App\Data\Referral\ReferralData as Referral;
use App\Enums\ApiGroup;
use App\Enums\ReferralType;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\PartnerPortal\Referrals\Http\Requests\CreateReferralRequest;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CreateReferralController extends Controller
{
    #[Operation('Create Partner Portal Referral')]
    #[Tag(ApiGroup::PartnerPortalReferrals->value)]
    #[OpenApiResponse(ReferralData::class)]
    public function __invoke(
        CreateReferralRequest $request,
        CreateReferral $createReferral,
    ): ReferralData {
        $referralHub = ReferralHub::find($request->input('referralHubId'));

        throw_if(
            is_null($referralHub?->group) || $referralHub->group->groupAppManagers()->isEmpty(),
            new RuntimeException('Referral hub does not have any group app managers.')
        );

        throw_if(
            ! $referralHub->supports_co_pilot && $request->enum('referralType', ReferralType::class) === ReferralType::CoPilot,
            ValidationException::withMessages(['referralType' => 'You may not submit co-pilot referrals to this referral hub.'])
        );

        throw_unless(
            is_null($request->input('referredById')) || $request->user()?->groups()->where('id', $referralHub?->group->id)->exists(),
            new RuntimeException("You are not allowed to submit to a referral hub you don't manage.")
        );

        return ReferralData::fromApplication(
            $createReferral(
                Referral::fromCreateReferralRequest($request, $referralHub)
            )
        );
    }
}
