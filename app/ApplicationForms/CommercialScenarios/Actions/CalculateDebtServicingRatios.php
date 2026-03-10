<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Actions;

use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\AvailableServicing;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\DebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ExistingServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\Period;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ProposedCommitment;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ProposedServicingRatios;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Money\Money;
use Brick\Math\BigNumber;
use Brick\Math\RoundingMode;
use Illuminate\Support\Collection;
use Spatie\LaravelData\DataCollection;

final readonly class CalculateDebtServicingRatios
{
    /**
     * @var \Illuminate\Support\Collection<array-key, \App\Calculators\FinancialScorecards\Data\Scorecard>
     */
    public function __invoke(CommercialScenario $scenario, Collection $scorecards): DebtServicingRatios
    {
        $scorecards = $scorecards->filter();

        $scorecardPeriodsByYear = $scorecards
            ->flatMap(fn ($scorecard) => $scorecard->periods->toCollection())
            ->groupBy('year')
            ->sortKeysDesc()
            ->filter(fn ($periods) => $periods->count() === $scorecards->count())
            ->slice(0, 4)
            ->values();

        $entities = $scenario
            ->load([
                'commercialScenarioEntities.commercialScenarioFacilities',
            ])
            ->commercialScenarioEntities;

        return new DebtServicingRatios(
            proposedCommitments: ProposedCommitment::collect($entities, DataCollection::class),
            years: Period::collect($scorecardPeriodsByYear->map(fn (Collection $year) => new Period(
                year: $year->first()->year,
                totalCommitments: Money::make(0)->add(...$entities->map->proposed_annual_repayment),
                existingServicingRatio: new ExistingServicingRatios(
                    debtToEbitda: $this->ratio(
                        Money::make(0)->add(...$entities->map->existing_amount_financed),
                        Money::make(0)->add(...$year->map->ebitda)
                    ),
                    interestCover: $this->ratio(
                        Money::make(0)->add(...$year->map->ebitda)->minus(
                            Money::make(0)->add(...$year->map->depreciationAmount, ...$year->map->amortisationAmount)
                        ),
                        Money::make(0)->add(...$year->map->interestPaid)
                    ),
                    debtServiceCover: $this->ratio(
                        Money::make(0)->add(...$year->map->ebitda),
                        Money::make(0)->add(...$entities->map->existing_annual_repayment)
                    ),
                ),
                availableServicings: AvailableServicing::collect(
                    $scorecards->map(fn (Scorecard $scorecard) => AvailableServicing::from(
                        $scorecard,
                        $year->first()->year
                    )),
                    DataCollection::class
                ),
                proposedServicingRatio: new ProposedServicingRatios(
                    debtToEbitda: $this->ratio(
                        Money::make(0)->add(...$entities->map->proposed_amount_financed),
                        Money::make(0)->add(...$year->map->ebitda)
                    ),
                    interestCover: $this->ratio(
                        Money::make(0)->add(...$year->map->ebitda)->minus(
                            Money::make(0)->add(...$year->map->depreciationAmount, ...$year->map->amortisationAmount)
                        ),
                        Money::make(0)->add(...$entities->map->proposed_annual_estimated_interest_paid)
                    ),
                    debtServiceCover: $this->ratio(
                        Money::make(0)->add(...$year->map->ebitda),
                        Money::make(0)->add(...$entities->map->proposed_annual_repayment)
                    ),
                )
            )), DataCollection::class)
        );
    }

    private function ratio(BigNumber|Money $dividend, BigNumber|Money $divisor): string
    {
        if ($dividend instanceof Money) {
            $dividend = $dividend->getAmount();
        }

        if ($divisor instanceof Money) {
            $divisor = $divisor->getAmount();
        }

        if ($divisor->isZero()) {
            return '0';
        }

        $ratio = $dividend
            ->toBigDecimal()
            ->dividedBy($divisor, 2, RoundingMode::HALF_UP);

        return $ratio->isZero() ? '0' : $ratio->__toString();
    }
}
