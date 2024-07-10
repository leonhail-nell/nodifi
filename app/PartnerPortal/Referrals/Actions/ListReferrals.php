<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Actions;

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class ListReferrals
{
    public function __invoke(
        User $user,
        ?ReferralHub $referralHub = null,
        ?ApplicationStatus $status = null,
        ?CarbonImmutable $dateFrom = null,
        ?CarbonImmutable $dateTo = null,
        ?string $name = null,
        ?User $userFilter = null,
    ) {
        $applications = Application::with(['owner', 'referredBy'])
            ->referral($user)
            ->when($referralHub, fn (Builder $query) => $query->where('group_id', $referralHub?->group->id))
            ->when($userFilter, fn (Builder $query) => $query->where('referred_by_id', $userFilter->id))
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->when($name, fn (Builder $query) => $query->whereNameLike($name))
            ->when($dateFrom && $dateTo,
                fn (Builder $query) => $query->whereBetween('created_at', [
                    $dateFrom?->startOfDay()->toDateString(),
                    $dateTo?->endOfDay()->toDateString(),
                ])
            );

        return ReferralData::collection(
            $applications
                ->orderBy('created_at', 'desc')
                ->paginate()
        );
    }
}
