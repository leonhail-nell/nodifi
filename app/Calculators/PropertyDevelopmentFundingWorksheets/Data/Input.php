<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Requests\PropertyDevelopmentFundingWorksheetRequest;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Input extends CalculatorInput
{
    public function __construct(
        public ?string $calculatorName,
        public ?string $address,
        public ?string $description,
        public float $sellingPercentage,
        public Money $totalPresales,
        #[DataCollectionOf(PropertyData::class)]
        public DataCollection $properties,
        public DevelopmentCosts $developmentCosts,
    ) {}

    public static function fromPropertyDevelopmentFundingWorksheetRequest(PropertyDevelopmentFundingWorksheetRequest $request): self
    {
        return new static(
            calculatorName: $request->input('calculatorName'),
            address: $request->input('address'),
            description: $request->input('description'),
            sellingPercentage: $request->float('sellingPercentage'),
            totalPresales: Money::make($request->input('totalPresales')),
            properties: PropertyData::collect($request->collect('properties'), DataCollection::class),
            developmentCosts: DevelopmentCosts::from($request->input('developmentCosts')),
        );
    }
}
