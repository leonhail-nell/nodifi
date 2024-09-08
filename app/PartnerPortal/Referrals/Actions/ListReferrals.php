<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Actions;

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;

class ListReferrals
{
    public function __invoke(
        User $user,
        int $page,
        int $perPage,
        ?ReferralHub $referralHub = null,
        /* @var \App\Nodifi\Enum\Values\ApplicationStatus[]|null */
        ?array $statuses = null,
        ?CarbonImmutable $dateFrom = null,
        ?CarbonImmutable $dateTo = null,
        ?string $name = null,
        ?User $userFilter = null,
    ): Paginator {
        return Application::with(['owner', 'referredTo', 'referredBy'])
            ->referrals($user)
            ->when($referralHub, fn (Builder $query) => $query->where('referred_to_id', $referralHub->id))
            ->when($userFilter, fn (Builder $query) => $query->where('referred_by_id', $userFilter->id))
            ->when($statuses,
                fn (Builder $query) => $query->whereIn('status', $statuses),
                fn (Builder $query) => $query->active()
            )
            ->when($name, fn (Builder $query) => $query->whereNameLike($name))
            ->when($dateTo, fn (Builder $query) => $query->whereDate('created_at', '<=', $dateTo->endOfDay()->toDateString()))
            ->when($dateFrom, fn (Builder $query) => $query->whereDate('created_at', '>=', $dateFrom->startOfDay()->toDateString()))
            ->orderBy('created_at', 'desc')
            ->paginate(
                perPage: $perPage,
                page: $page,
            );
    }
}
