<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class FinancialAnalysisData extends Data
{
    #[DataCollectionOf(Profitability::class)]
    public DataCollection $profitabilities;

    #[DataCollectionOf(CashFlow::class)]
    public DataCollection $cashFlows;

    #[DataCollectionOf(FinancialAnalysisCashRatio::class)]
    public DataCollection $cashRatios;

    public function __construct(private Scorecard $scorecard)
    {
        $this->profitabilities = Profitability::fromPeriods(...$scorecard->periods);
        $this->cashFlows = CashFlow::fromPeriods(...$scorecard->periods);
        $this->cashRatios = FinancialAnalysisCashRatio::collect($scorecard->periods, DataCollection::class);
    }

    public static function fromScorecard(Scorecard $scorecard): static
    {
        return new static(scorecard: $scorecard);
    }
}
