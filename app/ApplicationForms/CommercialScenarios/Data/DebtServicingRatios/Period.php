<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class Period extends Data
{
    #[Computed]
    public Money $totalAvailableForServicing;

    #[Computed]
    public Money $surplusOrDeficit;

    public function __construct(
        public string $year,
        public ExistingServicingRatios $existingServicingRatio,
        #[DataCollectionOf(AvailableServicing::class)]
        public DataCollection $availableServicings,
        public ProposedServicingRatios $proposedServicingRatio,
        public Money $totalCommitments,
    ) {
        $this->totalAvailableForServicing = $availableServicings->reduce(
            fn (Money $acc, AvailableServicing $availableServicing) => $acc->add(
                $availableServicing->netProfitBeforeTax,
                $availableServicing->amortisation,
                $availableServicing->depreciation,
                $availableServicing->interest,
                $availableServicing->totalIncomeExpenseAdjustments,
                $availableServicing->ownersSalaryAdjustments,
            ),
            Money::make(0)
        );

        $this->surplusOrDeficit = $this->totalAvailableForServicing->minus($totalCommitments);
    }
}
