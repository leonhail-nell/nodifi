<?php

declare(strict_types=1);

namespace App\Calculators\Data\FinancialAnalysis;

use App\Calculators\FinancialScorecards\Data\BusinessValuationData;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Data\Data;
use App\Models\Application\FinancialAnalysis;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessValueData extends Data
{
    public readonly Money $indicativeValuationAveEbitdao;

    /**
     * @param  \Spatie\LaravelData\Attributes\DataCollectionOf<\App\Calculators\FinancialScorecards\Data\BusinessValuation>  $data
     */
    public function __construct(
        public string $comments,
        #[DataCollectionOf(BusinessValuationData::class)]
        public DataCollection $data,
    ) {
        $this->indicativeValuationAveEbitdao = $data->toCollection()
            ->pluck('indicativeValuation')
            ->reduce(function (Money $carry, Money $valuation): Money {
                return $carry->add($valuation);
            }, Money::make(0))
            ->toRational()
            ->dividedBy($data->count())
            ->toMoney();
    }

    public static function fromFinancialAnalysis(
        FinancialAnalysis $analysis,
    ): static {
        return new static(
            comments: $analysis->business_value ?: '',
            data: BusinessValuationData::collection(
                $analysis->calculator->input->periods->toCollection()
                    ->sortByDesc('year')
                    ->take(4)
                    ->map(fn (Period $period) => new BusinessValuationData(
                        period: $period,
                        year: $period->year,
                        ebitdaoMultiplier: (float) data_get($analysis->earnings_multiple?->firstWhere('year', $period->year), 'ebitdao_multiplier') ?: 1
                    ))
                    ->reverse()
                    ->values()
            ),
        );
    }
}
