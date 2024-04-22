<?php

declare(strict_types=1);

namespace App\Calculators\Data\FinancialAnalysis;

use App\Calculators\FinancialScorecard\Data\BusinessValuationData;
use App\Data\Data;
use App\Models\Application\FinancialAnalysis;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class BusinessValueData extends Data
{
    /**
     * @param  \Spatie\LaravelData\Attributes\DataCollectionOf<\App\Calculators\FinancialScorecard\Data\BusinessValuation>  $data
     */
    public function __construct(
        public string $comments,
        #[DataCollectionOf(BusinessValuationData::class)]
        public DataCollection $data,
        public Money $indicativeValuationAveEbitdao,
    ) {
    }

    public static function fromFinancialAnalysis(
        FinancialAnalysis $analysis,
    ): static {
        return new static(
            comments: $analysis->business_value ?: '',
            data: $valuationData = BusinessValuationData::collection($analysis->calculator->input->periods),
            indicativeValuationAveEbitdao: $valuationData->toCollection()->pluck('indicativeValuation')->reduce(function (Money $carry, Money $valuation) {
                return $carry->add($valuation);
            }, Money::make(0)),
        );
    }
}
