<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Actions;

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\PartnerPortal\Referrals\Enums\Interval;
use App\PartnerPortal\Referrals\Enums\OverviewType;
use App\User;
use Illuminate\Database\Eloquent\Builder;

class GetTotalReferrals
{
    public function __invoke(
        User $user,
        ?ReferralHub $referralHub,
        Interval $interval,
        OverviewType $overviewType,
        bool $showOwnReferrals,
    ): int {
        return Application::with(['owner', 'referredTo', 'referredBy'])
            ->referrals($user)
            ->when($interval, fn (Builder $query) => $query->whereBetween('created_at', [
                $interval->start()->toDateTimeString(),
                $interval->end()->toDateTimeString(),
            ]))
            ->when($overviewType, fn (Builder $applications) => $this->filterByApplicationStatus($applications, $overviewType))
            ->when($referralHub, fn (Builder $query) => $query->where('referred_to_id', $referralHub->id))
            ->when($showOwnReferrals, fn (Builder $query) => $query->where('referred_by_id', $user->id))
            ->count();
    }

    private function filterByApplicationStatus(Builder $applications, OverviewType $overviewType): void
    {
        match ($overviewType) {
            OverviewType::Submitted => $applications,
            OverviewType::Active => $applications->active(),
            OverviewType::Settled => $applications->settled(),
        };
    }
}
