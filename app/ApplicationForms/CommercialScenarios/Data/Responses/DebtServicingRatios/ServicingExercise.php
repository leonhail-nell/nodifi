<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios;

use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\CommittedRepayment;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ProposedCommitment;
use App\Data\Data;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ServicingExercise extends Data
{
    const AVAILABLE_SERVICING = 'Total Available for Servicing';

    const TOTAL_COMMITMENTS = 'Total Commitments';

    const SURPLUS_CALCULATION = 'Surplus / (Deficit)';

    public function __construct(
        public ?string $businessName,
        /** @var string[] $years */
        public array $years,
        #[DataCollectionOf(ServicingExerciseData::class)]
        public DataCollection $data,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\AvailableServicing>  $availableServicings
     * @param  string[]  $years
     */
    public static function fromAvailableServicing(Collection $availableServicings, array $years): self
    {
        return new static(
            businessName: $availableServicings->first()->name,
            years: $years,
            data: ServicingExerciseData::collect([
                ServicingExerciseData::from(
                    $availableServicings->map->netProfitBeforeTax,
                    $years,
                    ServicingExerciseData::NET_PROFIT_BEFORE_TAX
                ),
                ServicingExerciseData::from(
                    $availableServicings->map->depreciation,
                    $years,
                    ServicingExerciseData::DEPRECIATION
                ),
                ServicingExerciseData::from(
                    $availableServicings->map->amortisation,
                    $years,
                    ServicingExerciseData::AMORTISATION
                ),
                ServicingExerciseData::from(
                    $availableServicings->map->interest,
                    $years,
                    ServicingExerciseData::INTEREST
                ),
                ServicingExerciseData::from(
                    $availableServicings->map->totalIncomeExpenseAdjustments,
                    $years,
                    ServicingExerciseData::TOTAL_INCOME_EXPENSE_ADJUSTMENTS
                ),
                ServicingExerciseData::from(
                    $availableServicings->map->ownersSalaryAdjustments,
                    $years,
                    ServicingExerciseData::OWNERS_SALARY_ADJUSTMENTS
                ),
            ], DataCollection::class),
        );
    }

    /**
     * @param  string[]  $years
     */
    public static function fromProposedCommitment(ProposedCommitment $proposedCommitment, array $years): self
    {
        return new static(
            businessName: $proposedCommitment->name,
            years: $years,
            data: ServicingExerciseData::collect(
                $proposedCommitment->repayments->map(
                    fn (CommittedRepayment $committedRepayment) => ServicingExerciseData::from(
                        collect($years)->map(fn () => $committedRepayment->proposedAnnualRepayment),
                        $years,
                        $committedRepayment->proposedProduct->value,
                    ),
                ),
                DataCollection::class
            ),
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Nodifi\Money\Money>  $calculations
     * @param  string[]  $years
     */
    public static function fromTotalCalculations(Collection $calculations, array $years, string $label): self
    {
        return new static(
            businessName: null,
            years: $years,
            data: ServicingExerciseData::collect([
                ServicingExerciseData::from(
                    $calculations,
                    $years,
                    $label,
                ),
            ], DataCollection::class),
        );
    }
}
