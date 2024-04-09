<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Calculators\FinancialScorecard\Enums\PeriodType;
use App\Calculators\FinancialScorecard\Requests\FinancialScorecardRequest;
use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class Scorecard extends Data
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
