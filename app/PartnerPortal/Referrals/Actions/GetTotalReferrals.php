<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Actions;

use App\Enums\Applications\ApplicationList;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\PartnerPortal\Referrals\Enums\Interval;
use App\User;
use Illuminate\Database\Eloquent\Builder;

class GetTotalReferrals
{
    public function __invoke(
        User $user,
        ?ReferralHub $referralHub,
        Interval $interval,
        ApplicationList $list,
        ?User $userFilter,
    ): int {
        return Application::with(['owner', 'referredBy'])
            ->referrals($user)
            ->when($interval, fn (Builder $query) => $query->whereBetween('created_at', [
                $interval->start()->toDateTimeString(),
                $interval->end()->toDateTimeString(),
            ]))
            ->when($list, fn (Builder $applications) => $this->filterByApplicationList($applications, $list))
            ->when($userFilter, fn (Builder $query) => $query->where('referred_by_id', $userFilter->id))
            ->when($referralHub, fn (Builder $query) => $query->where('group_id', $referralHub?->group->id))
            ->count();
    }

    private function filterByApplicationList(Builder $applications, ApplicationList $list): void
    {
        match ($list) {
            ApplicationList::Drafts => $applications->drafts(),
            ApplicationList::Submissions => $applications->submissions(),
            ApplicationList::Settled => $applications->settled(),
        };
    }
}
