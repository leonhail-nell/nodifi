<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\StatementsOfPosition\Requests\StatementOfPositionRequest;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Input extends CalculatorInput
{
    public function __construct(
        public ?string $description,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $cash,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $property,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $business,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $investment,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $vehicle,
        #[DataCollectionOf(AssetLiability::class)]
        public DataCollection $other,
    ) {
    }

    public static function fromRequest(StatementOfPositionRequest $request): self
    {
        return new static(
            description: $request->input('description'),
            cash: AssetLiability::collection($request->input('cash')),
            property: AssetLiability::collection($request->input('property')),
            business: AssetLiability::collection($request->input('business')),
            investment: AssetLiability::collection($request->input('investment')),
            vehicle: AssetLiability::collection($request->input('vehicle')),
            other: AssetLiability::collection($request->input('other')),
        );
    }
}
