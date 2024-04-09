<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class FinancialAnalysis extends Data
{
    #[DataCollectionOf(Profitability::class)]
    public DataCollection $profitabilities;

    #[DataCollectionOf(CashFlow::class)]
    public DataCollection $cashFlows;

    public function __construct(private Scorecard $scorecard)
    {
        $this->profitabilities = Profitability::fromPeriods(...$scorecard->periods);
        $this->cashFlows = CashFlow::fromPeriods(...$scorecard->periods);
    }
}
