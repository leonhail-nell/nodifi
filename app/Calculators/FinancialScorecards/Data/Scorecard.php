<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Calculators\FinancialScorecards\Requests\FinancialScorecardRequest;
use App\Models\Application\Business;
use App\Models\Application\Person;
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
        #[DataCollectionOf(CollectedIncomeExpenseAdjustment::class)]
        public DataCollection $collectedIncomeExpenseAdjustments,
        #[DataCollectionOf(CollectedIncomeExpenseAdjustment::class)]
        public DataCollection $collectedOtherIncomeExpenseAdjustments,
        #[DataCollectionOf(Period::class)]
        public ?DataCollection $collectedPeriods = null,
    ) {
        $this->collectedPeriods ??= Period::collect([], DataCollection::class);
    }

    public static function prepareForPipeline(array $properties): array
    {
        $properties['businessName'] = $properties['businessName'] ?? '' ?: '';
        $properties['businessId'] = $properties['businessId'] ?? '' ?: '';
        $properties['collectedIncomeExpenseAdjustments'] = $properties['collectedIncomeExpenseAdjustments'] ?? [] ?: [];
        $properties['collectedOtherIncomeExpenseAdjustments'] = $properties['collectedOtherIncomeExpenseAdjustments'] ?? [] ?: [];

        return $properties;
    }

    public static function fromArray(array $data): self
    {
        /** @var DataCollection<\App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustment> */
        $collectedIncomeExpenseAdjustments = CollectedIncomeExpenseAdjustment::collect($data['collectedIncomeExpenseAdjustments'] ?? [], DataCollection::class);

        /** @var DataCollection<\App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustment> */
        $collectedOtherIncomeExpenseAdjustments = CollectedIncomeExpenseAdjustment::collect($data['collectedOtherIncomeExpenseAdjustments'] ?? [], DataCollection::class);

        /** @var DataCollection<\App\Calculators\FinancialScorecards\Data\Period> $collectedPeriods */
        $collectedPeriods = Period::collect($data['collectedPeriods'] ?? [], DataCollection::class);

        return new self(
            businessName: $data['businessName'] ?? '',
            businessId: $data['businessId'] ?? '',
            numberOfPeriods: $data['numberOfPeriods'],
            description: $data['description'] ?? '',
            toYear: $data['toYear'],
            collectedIncomeExpenseAdjustments: $collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $collectedOtherIncomeExpenseAdjustments,
            periodType: PeriodType::from($data['periodType']),
            periods: Period::fromRequest(new DataCollection(Period::class, collect($data['periods'])->sortByDesc('year')->values())),
            collectedPeriods: $collectedPeriods,
        );
    }

    public static function fromRequest(FinancialScorecardRequest $request): static
    {
        /** @var DataCollection<\App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustment> */
        $collectedIncomeExpenseAdjustments = CollectedIncomeExpenseAdjustment::collect($request->input('collectedIncomeExpenseAdjustments') ?? [], DataCollection::class);

        /** @var DataCollection<\App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustment> */
        $collectedOtherIncomeExpenseAdjustments = CollectedIncomeExpenseAdjustment::collect($request->input('collectedOtherIncomeExpenseAdjustments') ?? [], DataCollection::class);

        return new static(
            businessName: $request->input('businessName') ?? '',
            businessId: $request->input('businessId') ?? '',
            numberOfPeriods: $request->input('numberOfPeriods'),
            description: $request->input('description') ?? '',
            toYear: $request->input('toYear'),
            collectedIncomeExpenseAdjustments: $collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $collectedOtherIncomeExpenseAdjustments,
            periodType: $request->enum('periodType', PeriodType::class),
            periods: Period::fromRequest(new DataCollection(Period::class, $request->input('periods'))),
            collectedPeriods: Period::collect($request->input('collectedPeriods'), DataCollection::class),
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
            collectedIncomeExpenseAdjustments: new DataCollection(CollectedIncomeExpenseAdjustment::class, []),
            collectedOtherIncomeExpenseAdjustments: new DataCollection(CollectedIncomeExpenseAdjustment::class, []),
            periods: Period::collect([
                Period::blank(),
            ], DataCollection::class),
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
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments->merge($scorecard->collectedIncomeExpenseAdjustments),
            collectedOtherIncomeExpenseAdjustments: $this->collectedOtherIncomeExpenseAdjustments->merge($scorecard->collectedOtherIncomeExpenseAdjustments),
            periods: Period::collect(
                $periods->transform(fn (Collection $periods) => $periods->reduce(
                    fn (Period $carry, Period $period) => $carry->aggregate($period),
                    Period::blank()
                ))->values(),
                DataCollection::class,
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
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $this->collectedOtherIncomeExpenseAdjustments,
            periods: $this->periods,
        );
    }

    public function forPerson(Person $person): self
    {
        return new self(
            businessId: $person->id,
            businessName: $person->display_name,
            numberOfPeriods: $this->numberOfPeriods,
            periodType: $this->periodType,
            description: $this->description,
            toYear: $this->toYear,
            collectedIncomeExpenseAdjustments: $this->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $this->collectedOtherIncomeExpenseAdjustments,
            periods: $this->periods,
        );
    }
}
