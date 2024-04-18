<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Actions;

use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\AvailableServicing;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\DebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ExistingServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\Period;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ProposedCommitment;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ProposedServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioEntityData;
use App\Calculators\FinancialScorecard\Data\Scorecard;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Money\Money;
use Brick\Math\BigNumber;
use Brick\Math\RoundingMode;
use Illuminate\Support\Collection;

class CalculateDebtServicingRatios
{
    /**
     * @var \Illuminate\Support\Collection<array-key, \App\Calculators\FinancialScorecard\Data\Scorecard>
     */
    public function __invoke(CommercialScenario $scenario, Collection $scorecards): DebtServicingRatios
    {
        $scorecardPeriodsByYear = $scorecards
            ->flatMap(fn ($scorecard) => $scorecard->periods->toCollection())
            ->groupBy('year')
            ->sortKeysDesc()
            ->filter(fn ($periods) => $periods->count() === $scorecards->count())
            ->slice(0, 4)->reverse()->values();

        $entitiesFromProvidedScorecards = $scenario
            ->commercialScenarioEntities
            ->filter(fn ($commercialScenarioEntity) => $scorecards
                ->map->businessId
                ->contains($commercialScenarioEntity->business->id)
            );

        $entitiesFromProvidedScorecardsAsDto = $entitiesFromProvidedScorecards->map(
            fn ($entity) => CommercialScenarioEntityData::from($entity)
        );

        return new DebtServicingRatios(
            proposedCommitments: ProposedCommitment::collection($entitiesFromProvidedScorecards),
            years: Period::collection($scorecardPeriodsByYear->map(fn (Collection $year) => new Period(
                year: $year->first()->year,
                totalCommitments: $this->totalYearlyCommitments($entitiesFromProvidedScorecards),
                existingServicingRatio: new ExistingServicingRatios(
                    // Total existing lending for all scenario entities divided
                    // by the sum of all ebitdoas for all scorecard periods
                    // for this year.
                    debtToEbitdao: $this->ratio(
                        Money::make(0)->add(...$entitiesFromProvidedScorecardsAsDto->map->existingLending),
                        Money::make(0)->add(...$year->map->ebitdao)
                    ),
                    // The sum of all ebitdoas for all scorecard periods for this
                    // year divided by the total existing repayments for all
                    // scenario entities.
                    debtServiceCover: $this->ratio(
                        Money::make(0)->add(...$year->map->ebitdao),
                        Money::make(0)->add(...$entitiesFromProvidedScorecardsAsDto->map->existingRepayment)
                            ->multipliedBy(12)
                    ),
                    // The sum of all ebitdoas for all scorecard periods for this
                    // year, minus the total depreciation amount for all scorecard
                    // periods by year, divided by the total interest paid for
                    // all scorecard periods by year.
                    interestCover: $this->ratio(
                        Money::make(0)->add(...$year->map->ebitdao)->minus(
                            Money::make(0)->add(...$year->map->depreciationAmount)
                        ),
                        Money::make(0)->add(...$year->map->interestPaid)
                    ),
                ),
                availableServicings: AvailableServicing::collection(
                    $scorecards->map(fn (Scorecard $scorecard) => AvailableServicing::from(
                        $scorecard,
                        $year->first()->year
                    ))
                ),
                proposedServicingRatio: new ProposedServicingRatios(
                    // Total proposed lending for all scenario entities divided
                    // by the sum of all ebitdoas for all scorecard periods
                    // for this year.
                    debtToEbitdao: $this->ratio(
                        Money::make(0)->add(...$entitiesFromProvidedScorecardsAsDto->map->proposedLending),
                        Money::make(0)->add(...$year->map->ebitdao)
                    ),
                    // The sum of all ebitdoas for all scorecard periods for this
                    // year divided by the total proposed repayments for all
                    // scenario entities.
                    debtServiceCover: $this->ratio(
                        Money::make(0)->add(...$year->map->ebitdao),
                        Money::make(0)->add(...$entitiesFromProvidedScorecardsAsDto->map->proposedRepayment)
                            ->multipliedBy(12)
                    ),
                )
            )))
        );
    }

    public function ratio(BigNumber|Money $dividend, BigNumber|Money $divisor): string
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

        return $dividend
            ->toBigDecimal()
            ->dividedBy($divisor, 2, RoundingMode::HALF_UP)
            ->__toString();
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\CommercialScenarioEntity>  $commercialScenarioEntities
     */
    public function totalYearlyCommitments(Collection $commercialScenarioEntities): Money
    {
        return Money::make(0)
            ->add(...$commercialScenarioEntities
                ->flatMap(fn ($entity) => $entity->facilities->toCollection())
                ->map->proposedRepayment
            )
            ->multipliedBy(12); // Facility data is persisted in months.
    }
}
