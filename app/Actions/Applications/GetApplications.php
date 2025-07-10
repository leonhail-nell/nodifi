<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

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
        bool $includeArchived = false,
        bool $filterCommercial = false,
    ): LengthAwarePaginator {
        return Application::with([
            'owner',
            'loan',
            'loan.actualLender',
            'people.parentParts',
            'businesses.parentParts',
            'leads',
        ])
            ->whereHas('owner', fn ($query) => $query->active()->accessible($user))
            ->when(filled($nameFilter),
                fn (Builder $applications) => $applications->whereNameLike($nameFilter)
            )
            ->when(filled($ownerUsers),
                fn (Builder $applications) => $applications->whereIn('owner_user_id', $ownerUsers)
            )
            ->when(filled($dateTo),
                fn (Builder $applications) => $applications->whereDate('created_at', '<=', $dateTo?->endOfDay()->toDateString())
            )
            ->when(filled($dateFrom),
                fn (Builder $applications) => $applications->whereDate('created_at', '>=', $dateFrom?->startOfDay()->toDateString())
            )
            ->when($includeArchived || filled($statuses),
                fn (Builder $applications) => $applications->where(function (Builder $query) use ($includeArchived, $statuses) {
                    if (filled($statuses)) {
                        $query->whereIn('status', $statuses);
                    }

                    $query->when($includeArchived,
                        fn (Builder $q) => $q->orWhereNotNull('archived_at'),
                        fn (Builder $q) => $q->whereNull('archived_at')
                    );
                }),
                fn (Builder $applications) => $applications->whereNull('archived_at')
            )
            ->when($filterCommercial || filled($productTypes),
                fn (Builder $applications) => $applications->where(function (Builder $query) use ($filterCommercial, $productTypes) {
                    if ($filterCommercial) {
                        $query->commercialLending();
                    }

                    if (filled($productTypes)) {
                        $query->orWhereHas('loan', fn ($loan) => $loan->whereIn('product_type', $productTypes));
                    }
                })
            )
            ->whereHas('loan', function (Builder $loan) use ($lenders, $requiredLoanAmountMin, $requiredLoanAmountMax) {
                $loan->when(filled($lenders), fn (Builder $query) => $query->whereIn('actual_lender_id', $lenders))
                    ->when($requiredLoanAmountMin > 0, fn (Builder $query) => $query->where('actual_required_loan_amount', '>=', $requiredLoanAmountMin))
                    ->when($requiredLoanAmountMax > 0, fn (Builder $query) => $query->where('actual_required_loan_amount', '<=', $requiredLoanAmountMax));
            })
            ->orderBy($sortField, $sortOrder)
            ->paginate(
                perPage: $perPage,
                page: $page
            );
    }
}
