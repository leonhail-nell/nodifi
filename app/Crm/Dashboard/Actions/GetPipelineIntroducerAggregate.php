<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use App\Crm\Dashboard\Contracts\PipelineIntroducerAggregateFilter;
use App\Crm\Dashboard\Data\PipelineIntroducerAggregateResult;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\RoleName;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\SplitCalculator;
use App\ReferralHubs\Actions\BulkResolveReferralHubAgreementsForApplications;
use App\User;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

final readonly class GetPipelineIntroducerAggregate
{
    public function __construct(
        private BulkResolveReferralHubAgreementsForApplications $resolveAgreements,
    ) {}

    /**
     * @param  Collection<Group>  $introducerGroups
     * @return Collection<PipelineIntroducerAggregateResult>
     */
    public function __invoke(
        Group $inBrokerGroup,
        IntroducerFilterType $filterType,
        Collection $introducerGroups,
        bool $lastMonth,
        PipelineIntroducerAggregateFilter $filter,
        ?User $user = null,
    ): Collection {
        return match ($filterType) {
            IntroducerFilterType::Both => $this->forPrivateIntroducers($inBrokerGroup, $introducerGroups, $lastMonth, $filter, $user)
                ->concat($this->forAfxGroups($inBrokerGroup, $introducerGroups, $lastMonth, $filter, $user)),
            IntroducerFilterType::Afx => $this->forAfxGroups($inBrokerGroup, $introducerGroups, $lastMonth, $filter, $user),
            IntroducerFilterType::PrivateIntroducer => $this->forPrivateIntroducers($inBrokerGroup, $introducerGroups, $lastMonth, $filter, $user),
        };
    }

    private function forAfxGroups(
        Group $inBrokerGroup,
        Collection $introducerGroups,
        bool $lastMonth,
        PipelineIntroducerAggregateFilter $filter,
        ?User $user,
    ): Collection {
        $applications = $inBrokerGroup
            ->applications()
            ->with(['loan', 'referredBy.defaultGroup', 'referredTo', 'group'])
            ->whereNotNull('applications.referred_by_id')
            ->whereNotNull('applications.referred_to_id')
            ->whereHas('referredBy', fn ($query) => $query->whereIn('default_group_id', $introducerGroups->pluck('id')->toArray()))
            ->when(
                filled($user) && ! $user->hasRole([RoleName::Admin, RoleName::TenantAppManager, RoleName::GroupAppManager]),
                fn (EloquentBuilder $query) => $query->where('applications.owner_user_id', $user?->id)
            )
            ->tap(fn (EloquentBuilder $query) => $filter->applyToAfxGroups($lastMonth, $query))
            ->get()
            ->filter(fn (Application $application) => filled($application->referredBy));

        $agreements = $this->resolveAgreements->__invoke($applications);

        return $applications
            ->groupBy(function (Application $application): string {
                /** @var User $referredBy */
                $referredBy = $application->referredBy;

                return $referredBy->defaultGroupOrFail()->id;
            })
            ->map(function (Collection $applications) use ($agreements): PipelineIntroducerAggregateResult {
                /** @var Application $application */
                $application = $applications->first();

                /** @var User $referredBy */
                $referredBy = $application->referredBy;
                $introducerGroup = $referredBy->defaultGroupOrFail();

                $totalCommissions = $applications->reduce(
                    fn (Money $carry, Application $application) => $carry->add(
                        $application->loan?->total_commissions ?: Money::make(0)
                    ),
                    Money::make(0)
                );

                $totalPartnerSplits = $applications->reduce(
                    fn (Money $carry, Application $application) => $carry->add(
                        filled($application->loan)
                            ? SplitCalculator::fromLoanAndAgreement($application->loan, $agreements->get($application->id))->toMoney()
                            : Money::make(0)
                    ),
                    Money::make(0)
                );

                return new PipelineIntroducerAggregateResult(
                    introducerId: $introducerGroup->id,
                    introducerName: $introducerGroup->name,
                    totalCommission: $totalCommissions,
                    partnerSplits: $totalPartnerSplits,
                    netCommission: $totalCommissions->minus($totalPartnerSplits),
                    records: $applications->count(),
                );
            })
            ->values();
    }

    private function forPrivateIntroducers(
        Group $inBrokerGroup,
        Collection $introducerGroups,
        bool $lastMonth,
        PipelineIntroducerAggregateFilter $filter,
        ?User $user,
    ): Collection {
        return DB::table('applications')
            ->select('introducer_groups.id as introducer_id')
            ->selectRaw('COALESCE(introducer_groups.name, \'\') as introducer_name')
            ->selectRaw('SUM(loans.actual_broker_commission_inc_gst + loans.actual_broker_fee + loans.actual_lender_rebate) as total_commission')
            ->selectRaw('COUNT(*) as records')
            ->leftJoin('loans', 'loans.application_id', '=', 'applications.id')
            ->leftJoin('users as introducer_users', 'introducer_users.id', '=', 'applications.referred_by_id')
            ->leftJoin('groups as introducer_groups', 'introducer_groups.id', '=', 'introducer_users.default_group_id')
            ->where('applications.group_id', $inBrokerGroup->id)
            ->whereNull('applications.referred_to_id')
            ->whereIn('introducer_groups.id', $introducerGroups->pluck('id'))
            ->when(
                filled($user) && ! $user->hasRole([RoleName::Admin, RoleName::TenantAppManager, RoleName::GroupAppManager]),
                fn (QueryBuilder $query) => $query->where('applications.owner_user_id', $user?->id)
            )
            ->tap(fn (QueryBuilder $query) => $filter->applyToPrivateIntroducers($lastMonth, $query))
            ->groupBy('introducer_groups.id')
            ->groupByRaw('COALESCE(introducer_groups.name, \'\')')
            ->get()
            ->map(fn (stdClass $record) => new PipelineIntroducerAggregateResult(
                introducerId: (string) $record->introducer_id,
                introducerName: $record->introducer_name,
                totalCommission: Money::make($record->total_commission),
                partnerSplits: null,
                netCommission: null,
                records: $record->records
            ));
    }
}
