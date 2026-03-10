<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Calculators\Enums\AggregationMethod;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Enums\DataSource;
use App\Data\Data;
use App\Models;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptType;

#[TypeScript]
class CalculatorData extends Data
{
    public function __construct(
        public string $id,
        public CalculatorType $type,
        public CarbonInterface $createdAt,
        public ?AggregationMethod $aggregationMethod,
        public ?DataSource $dataSource,
        public bool $isAggregable,
        public ?CalculatorInput $input,
        public ?CalculatorOutput $output,
        public bool $isForConsolidatedGroup,
        #[TypeScriptType('string[]')]
        /** @var array<array-key, string> */
        public array $aggregateChildren,
        public ?FinancialAnalysisData $analysis = null,
        #[DataCollectionOf(PartyData::class)]
        public ?DataCollection $parties = null,
        public string $description = '',
    ) {}

    public static function fromModel(Models\Application\Calculator $calculator): self
    {
        return new static(
            id: $calculator->id,
            type: $calculator->type,
            createdAt: $calculator->created_at,
            input: $calculator->input,
            output: CalculatorOutput::fromCalculator($calculator),
            analysis: ! is_null($calculator->input) ? FinancialAnalysisData::optional($calculator->analysis) : null,
            parties: PartyData::collect(
                $calculator->businesses->merge($calculator->people),
                DataCollection::class
            ),
            aggregationMethod: static::aggregationMethod($calculator),
            dataSource: $calculator->data_source,
            isAggregable: $calculator->shouldAggregate(),
            isForConsolidatedGroup: $calculator->isForApplication(),
            aggregateChildren: $calculator->aggregate_children ?: [],
            description: $calculator->input->description ?? '',
        );
    }

    private static function aggregationMethod(Models\Application\Calculator $calculator): ?AggregationMethod
    {
        return match (true) {
            $calculator->shouldAggregate() === false => null,
            empty($calculator->aggregate_children) === false => AggregationMethod::Automatic,
            default => AggregationMethod::Manual,
        };
    }
}
