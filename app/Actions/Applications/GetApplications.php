<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Crm\Deals\Enum\DealListView;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

final readonly class GetApplications
{
    /**
     * @return \Illuminate\Pagination\LengthAwarePaginator<\App\Models\Application\Application>
     */
    public function __invoke(
        User $user,
        int $page = 1,
        int $perPage = 15,
        ?string $sortField = null,
        ?string $sortOrder = null,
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
        ?DealListView $view = null,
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

        return Application::query()
            ->select('applications.*')
            ->with([
                'owner',
                'loan.actualLender',
                'people.parentParts',
                'people.occupancies.address',
                'businesses.parentParts',
                'businesses.addresses',
                'leads',
                'brokerNotes' => fn ($query) => $query->withoutScratchpad()->latest(),
            ])
            ->leftJoin('loans', 'loans.application_id', 'applications.id')
            ->leftJoin('leads', 'leads.application_id', 'applications.id')
            ->when($sortField === 'lender', fn (Builder $query) => $query
                ->leftJoin('lenders', 'lenders.id', 'loans.actual_lender_id')
            )
            ->when($sortField === 'owner', fn (Builder $query) => $query
                ->leftJoin('users', 'users.id', 'applications.owner_user_id')
            )
            ->when($sortField === 'state', $this->joinCurrentAddresses(...))
            ->groupBy('applications.id')
            ->when(filled($nameFilter), fn (Builder $query) => $query
                ->where(fn (Builder $query) => $query
                    ->whereNameLike($nameFilter)
                    ->orWhere('enquiry_reference', 'like', "%{$nameFilter}%")
                )
            )
            ->when($searchUsers->isNotEmpty(), fn (Builder $query) => $query
                ->whereIntegerInRaw('owner_user_id', $searchUsers)
            )
            ->when($view === DealListView::MyOpenDeals, fn (Builder $query) => $query
                ->where('applications.owner_user_id', $user->id)
                ->whereNotIn('applications.status', [
                    ApplicationStatus::closedWon(),
                    ApplicationStatus::closedLost(),
                ])
            )
            ->when($view === DealListView::MyNew, fn (Builder $query) => $query
                ->where('applications.owner_user_id', $user->id)
                ->where('applications.status', ApplicationStatus::new())
            )
            ->when($view === DealListView::MyReview, fn (Builder $query) => $query
                ->where('applications.owner_user_id', $user->id)
                ->where('applications.status', ApplicationStatus::review())
            )
            ->when($view === DealListView::MySubmitted, fn (Builder $query) => $query
                ->where('applications.owner_user_id', $user->id)
                ->where('applications.status', ApplicationStatus::submitted())
            )
            ->when($view === DealListView::MyApproved, fn (Builder $query) => $query
                ->where('applications.owner_user_id', $user->id)
                ->where('applications.status', ApplicationStatus::approved())
            )
            ->when($view === DealListView::MyCommitted, fn (Builder $query) => $query
                ->where('applications.owner_user_id', $user->id)
                ->where('applications.status', ApplicationStatus::committed())
            )
            ->when($view === DealListView::MySettlements, fn (Builder $query) => $query
                ->where('applications.owner_user_id', $user->id)
                ->where('applications.status', ApplicationStatus::closedWon())
            )
            ->when(filled($statuses), fn (Builder $query) => $query
                ->whereIn('status', $statuses)
            )
            ->when(filled($dateFrom), fn (Builder $query) => $query
                ->whereDate('applications.created_at', '>=', $dateFrom?->startOfDay()->toDateString())
            )
            ->when(filled($dateTo), fn (Builder $query) => $query
                ->whereDate('applications.created_at', '<=', $dateTo?->endOfDay()->toDateString())
            )
            ->withoutArchived()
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
            ->when(
                value: $view === DealListView::RecentlyViewed,
                callback: fn (Builder $query) => $this->applyRecentlyViewed($query, $user, $sortField, $sortOrder),
                default: fn (Builder $query) => $this->applyDefaultSort($query, $sortField, $sortOrder, $view),
            )
            ->paginate(perPage: $perPage, page: $page);
    }

    /**
     * Join the primary applicant's current address for state sorting.
     *
     * @see \App\Models\Application\Person::currentAddress()
     * @see \App\Models\Application\Business::currentAddress()
     */
    private function joinCurrentAddresses(Builder $query): void
    {
        $query
            ->leftJoin('parts', fn (JoinClause $join) => $join
                ->on('parts.application_id', 'applications.id')
                ->where('parts.kind_id', (string) Part::applicant())
                ->where('parts.priority', 1)
            )
            ->leftJoin('people', fn (JoinClause $join) => $join
                ->on('people.id', 'parts.child_partable_id')
                ->where('parts.child_partable_type', 'people')
            )
            ->leftJoin('businesses', fn (JoinClause $join) => $join
                ->on('businesses.id', 'parts.child_partable_id')
                ->where('parts.child_partable_type', 'businesses')
            )
            ->leftJoin('occupancies', fn (JoinClause $join) => $join
                ->on('occupancies.person_id', 'people.id')
                ->whereRaw('occupancies.id = (SELECT o.id FROM occupancies o WHERE o.person_id = people.id AND o.occupancy_situation = ? ORDER BY o.created_at DESC LIMIT 1)', ['Current'])
            )
            ->leftJoin('addresses as ra', 'ra.id', 'occupancies.address_id')
            ->leftJoin('addressables', fn (JoinClause $join) => $join
                ->on('addressables.addressable_id', 'businesses.id')
                ->where('addressables.addressable_type', 'businesses')
                ->whereRaw('addressables.address_id = (SELECT a.id FROM addresses a INNER JOIN addressables aa ON aa.address_id = a.id WHERE aa.addressable_id = businesses.id AND aa.addressable_type = ? ORDER BY a.created_at DESC LIMIT 1)', ['businesses'])
            )
            ->leftJoin('addresses as ba', 'ba.id', 'addressables.address_id');
    }

    private function applyRecentlyViewed(Builder $query, User $user, ?string $sortField, ?string $sortOrder): void
    {
        $query->joinSub(
            Activity::query()
                ->selectRaw('subject_id, MAX(created_at) as last_viewed_at')
                ->causedBy($user)
                ->forEvent('viewed')
                ->where('subject_type', (new Application())->getMorphClass())
                ->where('created_at', '>=', now()->subDays(90))
                ->groupBy('subject_id')
                ->limit(200),
            'recent_views',
            'recent_views.subject_id',
            'applications.id',
        );

        if ($sortField !== null) {
            $this->applySorting($query, $sortField, (string) $sortOrder);
        } else {
            $query->orderByDesc('recent_views.last_viewed_at');
        }
    }

    private function applyDefaultSort(Builder $query, ?string $sortField, ?string $sortOrder, ?DealListView $view = null): void
    {
        if ($sortField !== null) {
            $this->applySorting($query, $sortField, (string) $sortOrder);
        } else {
            $query->orderByDesc(match ($view) {
                DealListView::MyNew, DealListView::MyReview, DealListView::MySubmitted, DealListView::MyApproved, DealListView::MyCommitted, DealListView::MySettlements => 'applications.updated_at',
                default => 'applications.created_at',
            });
        }
    }

    private function applySorting(Builder $query, string $sortField, string $sortOrder): void
    {
        $query->orderBy($this->sortColumn($sortField), $sortOrder);
    }

    private function sortColumn(string $sortField): Expression|string
    {
        return match ($sortField) {
            'enquiry_amount' => DB::raw('MAX(loans.lead_loan_amount)'),
            'number_of_attempts' => DB::raw('MAX(leads.contact_attempts)'),
            'lead_purpose' => DB::raw('MAX(leads.purpose)'),
            'total_commission_ex_gst' => DB::raw('MAX((loans.actual_broker_fee + loans.actual_lender_rebate + loans.actual_broker_commission_inc_gst) / 11 * 10)'),
            'state' => DB::raw('MAX(COALESCE(ra.state, ba.state))'),
            'lender' => DB::raw('MAX(lenders.name)'),
            'required_loan_amount' => DB::raw('MAX(loans.actual_required_loan_amount)'),
            'owner' => DB::raw('MAX(CONCAT(users.first_name, \' \', users.last_name))'),
            default => "applications.{$sortField}",
        };
    }
}
