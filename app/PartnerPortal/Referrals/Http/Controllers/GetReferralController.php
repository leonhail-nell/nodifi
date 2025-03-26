<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use Illuminate\Http\Response;

final class GetReferralController extends Controller
{
    public function __invoke(
        Application $application,
    ): ReferralData {
        $this->authorize('view', $application);

        abort_unless(
            filled($application->referredTo) && filled($application->referredBy),
            Response::HTTP_NOT_FOUND,
        );

        return ReferralData::fromApplication($application);
    }
}
