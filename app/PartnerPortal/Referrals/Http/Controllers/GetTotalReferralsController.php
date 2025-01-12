<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Models\Application\ReferralHub;
use App\PartnerPortal\Referrals\Actions\GetTotalReferrals;
use App\PartnerPortal\Referrals\Data\Responses\TotalReferralsData;
use App\PartnerPortal\Referrals\Enums\Interval;
use App\PartnerPortal\Referrals\Enums\OverviewType;
use App\PartnerPortal\Referrals\Http\Requests\GetTotalReferralsRequest;

readonly class GetTotalReferralsController
{
    public function __invoke(
        GetTotalReferrals $referralsCount,
        GetTotalReferralsRequest $request,
    ): TotalReferralsData {
        $user = $request->user();
        $referralHub = ReferralHub::find($request->input('referralHub'));
        $interval = $request->enum('interval', Interval::class) ?? Interval::ThisFinancialYear;
        $showOwnReferrals = $request->boolean('showOwnReferrals');

        return new TotalReferralsData(
            submitted: $referralsCount(
                user: $user,
                referralHub: $referralHub,
                overviewType: OverviewType::Submitted,
                interval: $interval,
                showOwnReferrals: $showOwnReferrals
            ),
            active: $referralsCount(
                user: $user,
                referralHub: $referralHub,
                overviewType: OverviewType::Active,
                interval: $interval,
                showOwnReferrals: $showOwnReferrals
            ),
            settled: $referralsCount(
                user: $user,
                referralHub: $referralHub,
                overviewType: OverviewType::Settled,
                interval: $interval,
                showOwnReferrals: $showOwnReferrals
            ),
        );
    }
}
