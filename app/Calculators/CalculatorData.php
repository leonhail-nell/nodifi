<?php

declare(strict_types=1);

namespace App\Calculators;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Data\Applications\BusinessData;
use App\Data\Data;
use App\Data\PersonData;
use App\Models as Models;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class CalculatorData extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public string $id,
        public CalculatorType $type,
        public CarbonInterface $createdAt,
        public ?CalculatorInput $input = null,
        #[DataCollectionOf(PersonData::class)]
        public ?DataCollection $people = null,
        #[DataCollectionOf(BusinessData::class)]
        public ?DataCollection $businesses = null,
    ) {
    }

    public static function fromModel(Models\Application\Calculator $calculator): self
    {
        return new static(
            id: $calculator->id,
            type: $calculator->type,
            createdAt: $calculator->created_at,
            input: $calculator->input,
            people: PersonData::collection($calculator->people),
            businesses: BusinessData::collection($calculator->businesses),
        );
    }
}
