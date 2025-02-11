<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Calculators\FinancialScorecards\Requests\FinancialScorecardRequest;
use App\Models\Application\Business;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Scorecard extends CalculatorInput
{
    public function __construct(
        public ?string $businessName,
        public string $businessId,
        public string $numberOfPeriods,
        public PeriodType $periodType,
        public ?string $description,
        public string $toYear,
        #[DataCollectionOf(Period::class)]
        public DataCollection $periods,
        #[DataCollectionOf(Period::class)]
        public ?DataCollection $collectedPeriods = null,
    ) {
        $this->collectedPeriods ??= Period::collection([]);
    }

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['businessName'] = $properties->get('businessName') ?: '';
        $properties['businessId'] = $properties->get('businessId') ?: '';

        return $properties;
    }

    public static function fromRequest(FinancialScorecardRequest $request): static
    {
        return new static(
            businessName: $request->input('businessName') ?? '',
            businessId: $request->input('businessId') ?? '',
            numberOfPeriods: $request->input('numberOfPeriods'),
            description: $request->input('description') ?? '',
            toYear: $request->input('toYear'),
            periodType: $request->enum('periodType', PeriodType::class),
            periods: Period::collection($request->input('periods')),
            collectedPeriods: Period::collection($request->input('collectedPeriods')),
        );
    }

    public static function blank(): static
    {
        return new static(
            businessName: '',
            businessId: '',
            numberOfPeriods: '1',
            periodType: PeriodType::Financial,
            description: '',
            toYear: (string) Date::today()->year,
            periods: Period::collection([
                Period::blank(),
            ]),
        );
    }

    public function aggregate(Scorecard $scorecard): static
    {
        /** @var \Illuminate\Support\Collection $periods */
        $periods = $this->periods->toCollection()
            ->concat($scorecard->periods)
            ->groupBy('year')
            ->sortKeysDesc()
            ->take(4)
            ->reverse();

        return new static(
            businessName: $this->businessName,
            businessId: $this->businessId,
            numberOfPeriods: (string) $periods->count(),
            periodType: $this->periodType,
            description: $this->description,
            toYear: (string) $periods->keys()->max(),
            periods: Period::collection(
                $periods->transform(fn (Collection $periods) => $periods->reduce(
                    fn (Period $carry, Period $period) => $carry->aggregate($period),
                    Period::blank()
                ))->values()
            ),
        );
    }

    public function forBusiness(Business $business): static
    {
        return new static(
            businessId: $business->id,
            businessName: $business->display_name,
            numberOfPeriods: $this->numberOfPeriods,
            periodType: $this->periodType,
            description: $this->description,
            toYear: $this->toYear,
            periods: $this->periods,
        );
    }
}
