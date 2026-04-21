<?php

declare(strict_types=1);

namespace App\Crm\Actions\Reports;

use App\Concerns\FinancialYears;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Actions\BulkResolveReferralHubAgreementsForApplications;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final readonly class FinancialYearIntroducerReport
{
    use FinancialYears;

    public function __construct(
        private BulkResolveReferralHubAgreementsForApplications $bulkResolveReferralHubAgreementsForApplications,
    ) {}

    /**
     * @param  Closure(Application, ?ReferralHubAgreement): Money  $getMoney
     * @return array<array{0: string, 1: array<array{0: string, 1: float}>}>
     */
    public function __invoke(
        Group $brokerGroup,
        ?Collection $introducerGroups,
        Closure $getMoney,
    ): array {
        $applications = $brokerGroup
            ->applications()
            ->with(['loan', 'referredBy.defaultGroup'])
            ->whereNotNull('referred_to_id')
            ->whereNotNull('referred_by_id')
            ->whereHas('referredBy', fn (Builder $query) => $query
                ->whereNotNull('default_group_id')
                ->when(
                    ! is_null($introducerGroups),
                    fn (Builder $query) => $query->whereIn('default_group_id', $introducerGroups?->pluck('id'))
                )
            )
            ->where('status', ApplicationStatus::closedWon());

        $thisFinancialYearApplications = (clone $applications)
            ->whereBetween('settlement_date', [
                self::startOfFinancialYear(now()),
                self::endOfFinancialYear(now()),
            ])
            ->get();

        $lastFinancialYearApplications = (clone $applications)
            ->whereBetween('settlement_date', [
                self::startOfFinancialYear(now()->subYear()),
                self::endOfFinancialYear(now()->subYear()),
            ])
            ->get();

        $thisFinancialYearAgreements = $this->bulkResolveReferralHubAgreementsForApplications->__invoke($thisFinancialYearApplications);
        $lastFinancialYearAgreements = $this->bulkResolveReferralHubAgreementsForApplications->__invoke($lastFinancialYearApplications);

        $thisFinancialYearApplications = $thisFinancialYearApplications
            ->reject(fn (Application $application) => is_null($thisFinancialYearAgreements->get($application->id)))
            ->values();

        $lastFinancialYearApplications = $lastFinancialYearApplications
            ->reject(fn (Application $application) => is_null($lastFinancialYearAgreements->get($application->id)))
            ->values();

        return collect(['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'])
            ->map(function (string $month) use (
                $thisFinancialYearApplications,
                $thisFinancialYearAgreements,
                $lastFinancialYearApplications,
                $lastFinancialYearAgreements,
                $getMoney,
            ) {
                $inMonth = fn (Application $application) => $application->created_at?->format('M') === $month;

                $thisYearByIntroducer = $thisFinancialYearApplications
                    ->filter($inMonth)
                    ->groupBy(fn (Application $application) => $application->referredBy?->defaultGroup?->name ?: 'Unknown')
                    ->map(fn (Collection $group) => $this->sumMoneys($group, $thisFinancialYearAgreements, $getMoney))
                    ->map(fn (float $amount, string $introducer) => [$introducer, $amount])
                    ->values();

                $lastYearTotal = $this->sumMoneys(
                    $lastFinancialYearApplications->filter($inMonth),
                    $lastFinancialYearAgreements,
                    $getMoney,
                );

                return [
                    $month,
                    $thisYearByIntroducer
                        ->pushWhen($lastYearTotal > 0, ['Last Financial Year', $lastYearTotal])
                        ->toArray(),
                ];
            })
            ->values()
            ->toArray();
    }

    /**
     * @param  Closure(Application, ?ReferralHubAgreement): Money  $getMoney
     */
    private function sumMoneys(Collection $applications, Collection $agreements, Closure $getMoney): float
    {
        return $applications
            ->reduce(
                fn (Money $carry, Application $application) => $carry->add(
                    filled($application->loan)
                        ? $getMoney($application, $agreements->get($application->id))
                        : Money::make(0)
                ),
                Money::make(0)
            )
            ->toFloat();
    }
}
