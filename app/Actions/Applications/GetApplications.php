<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

final readonly class GetApplications
{
    /**
     * @return \Illuminate\Pagination\LengthAwarePaginator<\App\Models\Application\Application>
     */
    public function __invoke(
        User $user,
        int $page = 1,
        int $perPage = 15,
        string $sortField = 'created_at',
        string $sortOrder = 'desc',
        string $nameFilter = '',
        /** @param \App\Enums\Applications\ProductType[]|null */
        array $productTypes = [],
        /** @param  string[]|null  */
        array $ownerUsers = [],
        /** @param  \App\Nodifi\Enum\Values\ApplicationStatus[]|null */
        array $statuses = [],
        /** @param  string[]|null */
        array $lenders = [],
        float $requiredLoanAmountMin = 0.0,
        float $requiredLoanAmountMax = 0.0,
        ?CarbonInterface $dateFrom = null,
        ?CarbonInterface $dateTo = null,
        bool $filterCommercial = false,
    ): LengthAwarePaginator {
        // Rather than performing a `whereHas` (`EXISTS`) query to get applications for accessible
        // users, we first fetch the accessible users for the relevant user we then filter down
        // for explicit application owner, and limit results based on the users of interest.
        $searchUsers = collect()->when(
            value: $user->canRead('all', User::TYPE),
            // A user that can access all users still needs to filter when `$ownerUsers` are set
            callback: fn (Collection $users) => $users->merge($ownerUsers),
            // When a user can't access all users, we need to ensure that we limit the owner
            // filtering to just the subset of users that the user actually has access to.
            default: fn (Collection $users) => $users->merge(
                User::active()->accessible($user)->select('id')->pluck('id')
            )->when(filled($ownerUsers), fn (Collection $users) => $users->intersect($ownerUsers))
        )
            ->unique()
            ->values();

        return Application::with([
            'owner',
            'loan.actualLender',
            'people.parentParts',
            'businesses.parentParts',
            'leads',
        ])
            ->when(filled($nameFilter), fn (Builder $query) => $query->whereNameLike($nameFilter))
            ->when($searchUsers->isNotEmpty(), fn (Builder $query) => $query->whereIntegerInRaw('owner_user_id', $searchUsers))
            ->when(filled($statuses), fn (Builder $query) => $query->whereIn('status', $statuses))
            ->when(filled($dateTo),
                fn (Builder $query) => $query->whereDate('created_at', '<=', $dateTo?->endOfDay()->toDateString())
            )
            ->when(filled($dateFrom),
                fn (Builder $query) => $query->whereDate('created_at', '>=', $dateFrom?->startOfDay()->toDateString())
            )
            ->when($filterCommercial || filled($productTypes), fn (Builder $query) => $query
                ->where(function (Builder $query) use ($filterCommercial, $productTypes) {
                    if ($filterCommercial) {
                        $query->commercialLending();
                    }

                    if (filled($productTypes)) {
                        $query->orWhereHas('loan', fn ($loan) => $loan->whereIn('product_type', $productTypes));
                    }
                })
            )
            ->whereHas('loan', fn ($loan) => $loan
                ->when(filled($lenders), fn (Builder $query) => $query->whereIn('actual_lender_id', $lenders))
                ->when($requiredLoanAmountMin > 0, fn (Builder $query) => $query->where('actual_required_loan_amount', '>=', $requiredLoanAmountMin))
                ->when($requiredLoanAmountMax > 0, fn (Builder $query) => $query->where('actual_required_loan_amount', '<=', $requiredLoanAmountMax))
            )
            ->orderBy($sortField, $sortOrder)
            ->paginate(
                perPage: $perPage,
                page: $page
            );
    }
}
