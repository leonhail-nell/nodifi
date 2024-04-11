<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\FinancialScorecard\Enums\PeriodType;
use App\Calculators\FinancialScorecard\Requests\FinancialScorecardRequest;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class Scorecard extends CalculatorInput
{
    public function __construct(
        public string $businessName,
        public string $businessId,
        public string $numberOfPeriods,
        public PeriodType $periodType,
        #[DataCollectionOf(Period::class)]
        public DataCollection $periods,
    ) {
    }

    protected static function fromRequest(FinancialScorecardRequest $request): static
    {
        return new static(
            businessName: $request->input('businessName'),
            businessId: $request->input('businessId'),
            numberOfPeriods: $request->input('numberOfPeriods'),
            periodType: $request->enum('periodType', PeriodType::class),
            periods: Period::collection($request->input('periods')),
        );
    }
}
