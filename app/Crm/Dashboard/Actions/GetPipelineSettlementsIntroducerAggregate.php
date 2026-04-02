<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Actions;

use App\Crm\Dashboard\Data\PipelineIntroducerAggregateResult;
use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use stdClass;

final readonly class GetPipelineSettlementsIntroducerAggregate
{
    /**
     * @param  \Illuminate\Support\Collection<\App\Models\Application\Group>  $introducerGroups
     * @return \Illuminate\Support\Collection<\App\Crm\Dashboard\Data\PipelineIntroducerAggregateResult>
     */
    public function __invoke(
        Group $inBrokerGroup,
        ?IntroducerFilterType $filterType,
        Collection $introducerGroups,
        bool $lastMonth = false,
    ): Collection {
        $inMonth = $lastMonth ? Date::now()->subMonthNoOverflow() : Date::now();

        return match ($filterType) {
            IntroducerFilterType::Both => $this->forPrivateIntroducers($inBrokerGroup, $introducerGroups, $inMonth)
                ->concat($this->forAfxGroups($inBrokerGroup, $introducerGroups, $inMonth)),
            IntroducerFilterType::Afx => $this->forAfxGroups($inBrokerGroup, $introducerGroups, $inMonth),
            IntroducerFilterType::PrivateIntroducer => $this->forPrivateIntroducers($inBrokerGroup, $introducerGroups, $inMonth),
            null => collect(),
        };
    }

    private function forAfxGroups(Group $inBrokerGroup, Collection $introducerGroups, CarbonInterface $inMonth): Collection
    {
        return $inBrokerGroup
            ->applications()
            ->with(['loan', 'referredBy.defaultGroup', 'referredTo', 'group'])
            ->where('applications.status', ApplicationStatus::closedWon())
            ->whereBetween('applications.settlement_date', [
                $inMonth->startOfMonth(),
                $inMonth->endOfMonth(),
            ])
            ->whereNotNull('applications.referred_by_id')
            ->whereNotNull('applications.referred_to_id')
            ->whereHas('referredBy', fn ($query) => $query->whereIn('default_group_id', $introducerGroups->pluck('id')->toArray()))
            ->get()
            ->filter(fn (Application $application) => filled($application->referredBy))
            ->groupBy(function (Application $application): string {
                /** @var \App\User $referredBy */
                $referredBy = $application->referredBy;

                return $referredBy->defaultGroupOrFail()->id;
            })
            ->map(function (Collection $applications): PipelineIntroducerAggregateResult {
                /** @var \App\Models\Application\Application $application */
                $application = $applications->first();

                /** @var \App\User $referredBy */
                $referredBy = $application->referredBy;
                $introducerGroup = $referredBy->defaultGroupOrFail();

                $totalCommissions = $applications->reduce(
                    fn (Money $carry, Application $app) => $carry->add(
                        $app->loan?->total_commissions ?: Money::make(0)
                    ),
                    Money::make(0)
                );

                $totalPartnerSplits = $applications->reduce(
                    fn (Money $carry, Application $app) => $carry->add(
                        Money::make($app->actual_partner_split)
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

    private function forPrivateIntroducers(Group $inBrokerGroup, Collection $introducerGroups, CarbonInterface $inMonth): Collection
    {
        return DB::table('applications')
            ->select('introducer_groups.id as introducer_id')
            ->selectRaw('COALESCE(introducer_groups.name, \'\') as introducer_name')
            ->selectRaw('SUM(loans.actual_broker_commission_inc_gst + loans.actual_broker_fee + loans.actual_lender_rebate) as total_commission')
            ->selectRaw('COUNT(*) as records')
            ->leftJoin('loans', 'loans.application_id', '=', 'applications.id')
            ->leftJoin('users as introducer_users', 'introducer_users.id', '=', 'applications.referred_by_id')
            ->leftJoin('groups as introducer_groups', 'introducer_groups.id', '=', 'introducer_users.default_group_id')
            ->where('applications.group_id', $inBrokerGroup->id)
            ->where('applications.status', ApplicationStatus::closedWon())
            ->whereNull('applications.referred_to_id')
            ->whereBetween('applications.settlement_date', [
                $inMonth->startOfMonth(),
                $inMonth->endOfMonth(),
            ])
            ->whereIn('introducer_groups.id', $introducerGroups->pluck('id'))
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
