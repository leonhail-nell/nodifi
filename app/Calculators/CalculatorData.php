<?php

declare(strict_types=1);

namespace App\Calculators;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Data\FinancialAnalysisData;
use App\Calculators\Data\PartyData;
use App\Calculators\Enums\AggregationMethod;
use App\Calculators\Enums\CalculatorType;
use App\Data\Data;
use App\Models as Models;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptType;

#[TypeScript]
class CalculatorData extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public string $id,
        public CalculatorType $type,
        public CarbonInterface $createdAt,
        public ?AggregationMethod $aggregationMethod,
        public bool $isAggregable,
        public ?CalculatorInput $input,
        public bool $isForConsolidatedGroup,
        #[TypeScriptType('string[]')]
        /** @var array<array-key, string> */
        public array $aggregateChildren,
        public ?FinancialAnalysisData $analysis = null,
        #[DataCollectionOf(PartyData::class)]
        public ?DataCollection $parties = null,
        public string $description = '',
    ) {
    }

    public static function fromModel(Models\Application\Calculator $calculator): self
    {
        return new static(
            id: $calculator->id,
            type: $calculator->type,
            createdAt: $calculator->created_at,
            input: $calculator->input,
            analysis: $calculator->input ? FinancialAnalysisData::optional($calculator->analysis) : null,
            parties: PartyData::collection(
                $calculator->businesses->merge($calculator->people),
            ),
            aggregationMethod: static::aggregationMethod($calculator),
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
