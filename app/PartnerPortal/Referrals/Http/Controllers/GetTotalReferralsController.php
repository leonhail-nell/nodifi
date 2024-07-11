<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Enums\ApiGroup;
use App\Enums\Applications\ApplicationList;
use App\Models\Application\ReferralHub;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\PartnerPortal\Referrals\Actions\GetTotalReferrals;
use App\PartnerPortal\Referrals\Data\Responses\TotalReferralsData;
use App\PartnerPortal\Referrals\Enums\Interval;
use App\PartnerPortal\Referrals\Http\Requests\GetTotalReferralsRequest;
use App\User;

readonly class GetTotalReferralsController
{
    #[Operation('Get Total of Referrals')]
    #[Tag(ApiGroup::PartnerPortalReferrals->value)]
    #[Request(GetTotalReferralsRequest::class)]
    #[Response(TotalReferralsData::class)]
    public function __invoke(
        GetTotalReferrals $referralsCount,
        GetTotalReferralsRequest $request,
    ) {
        $user = $request->user();
        $referralHub = ReferralHub::find($request->input('referralHub'));
        $interval = $request->enum('interval', Interval::class) ?? Interval::ThisFinancialYear;
        $userFilter = User::find($request->userFilter());

        return new TotalReferralsData(
            submitted: $referralsCount(user: $user, referralHub: $referralHub, list: ApplicationList::Submissions, interval: $interval, userFilter: $userFilter),
            active: $referralsCount(user: $user, referralHub: $referralHub, list: ApplicationList::Drafts, interval: $interval, userFilter: $userFilter),
            settled: $referralsCount(user: $user, referralHub: $referralHub, list: ApplicationList::Settled, interval: $interval, userFilter: $userFilter),
        );
    }
}
