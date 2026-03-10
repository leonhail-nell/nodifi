<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios;

use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\AvailableServicing;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\DebtServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\Period;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ProposedCommitment;
use App\Data\Data;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class DebtServicingRatioOutput extends Data
{
    public function __construct(
        public ServicingRatios $existingServicingRatios,
        #[DataCollectionOf(ServicingExercise::class)]
        public DataCollection $availableServicing,
        #[DataCollectionOf(ServicingExercise::class)]
        public DataCollection $commitments,
        public ServicingExercise $surplusOrDeficit,
        public ServicingRatios $proposedServicingRatios,
    ) {}

    public static function fromDebtServicingRatios(DebtServicingRatios $debtServicingRatio): self
    {
        $years = $debtServicingRatio->years->toCollection()->pluck('year')->toArray();

        /** @var \Illuminate\Support\Collection<int, \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\Period> $debtServicingPeriods */
        $debtServicingPeriods = $debtServicingRatio
            ->years->toCollection();

        $availableServicingByBusiness = $debtServicingPeriods
            ->flatMap(function (Period $period, int $key) {
                /** @var \Illuminate\Support\Collection */
                $result = $period->availableServicings->toCollection();

                return $result;
            })
            ->groupBy(fn (AvailableServicing $availableServicing) => $availableServicing->id)
            ->values();

        return new static(
            existingServicingRatios: ServicingRatios::fromExistingServicingRatios(
                $debtServicingPeriods->map->existingServicingRatio,
                $years
            ),
            availableServicing: ServicingExercise::collect([
                ...$availableServicingByBusiness->map(
                    fn (Collection $availableServicings) => ServicingExercise::from($availableServicings, $years)
                ),
                ServicingExercise::from($debtServicingPeriods->map->totalAvailableForServicing, $years, ServicingExercise::AVAILABLE_SERVICING),
            ], DataCollection::class),
            commitments: ServicingExercise::collect([...$debtServicingRatio->proposedCommitments->map(
                fn (ProposedCommitment $proposedCommitment) => ServicingExercise::from($proposedCommitment, $years)
            ),
                ServicingExercise::from($debtServicingPeriods->map->totalCommitments, $years, ServicingExercise::TOTAL_COMMITMENTS),
            ], DataCollection::class),
            surplusOrDeficit: ServicingExercise::fromTotalCalculations(
                $debtServicingPeriods->map->surplusOrDeficit,
                $years,
                ServicingExercise::SURPLUS_CALCULATION
            ),
            proposedServicingRatios: ServicingRatios::fromProposedServicingRatios(
                $debtServicingPeriods->map->proposedServicingRatio,
                $years
            ),
        );
    }
}
