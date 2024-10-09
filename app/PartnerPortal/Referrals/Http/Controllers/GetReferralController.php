<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GetReferralController extends Controller
{
    #[Operation('Get Partner Portal Referral')]
    #[Tag(ApiGroup::PartnerPortalReferrals->value)]
    #[OpenApiResponse(ReferralData::class)]
    public function __invoke(
        Request $request,
        Application $application,
    ): ReferralData {
        $this->authorize('view', $application);

        abort_unless(
            filled($application->referredTo) && filled($application->referredBy) && filled($application->lead),
            Response::HTTP_NOT_FOUND,
        );

        return ReferralData::fromApplication($application);
    }
}
