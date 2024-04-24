<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\PropertyDevelopmentFundingWorksheet\Requests\PropertyDevelopmentFundingWorksheetRequest;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class Input extends CalculatorInput
{
    public function __construct(
        public string $calculatorName,
        public ?string $address,
        public ?string $description,
        public float $sellingPercentage,
        public Money $totalPresales,
        #[DataCollectionOf(PropertyData::class)]
        public DataCollection $properties,
        public DevelopmentCosts $developmentCosts,
    ) {
    }

    public static function fromPropertyDevelopmentFundingWorksheetRequest(PropertyDevelopmentFundingWorksheetRequest $request): self
    {
        return new static(
            calculatorName: $request->input('calculatorName'),
            address: $request->input('address'),
            description: $request->input('description'),
            sellingPercentage: $request->float('sellingPercentage'),
            totalPresales: Money::make($request->input('totalPresales')),
            properties: PropertyData::collection($request->collect('properties')),
            developmentCosts: DevelopmentCosts::from($request->input('developmentCosts')),
        );
    }

    public static function fromCalculatorInputArray(array $input): self
    {
        return new static(
            calculatorName: $input['calculatorName'],
            address: $input['address'],
            description: $input['description'],
            sellingPercentage: floatval($input['sellingPercentage']),
            totalPresales: Money::make($input['totalPresales']),
            properties: PropertyData::collection($input['properties']),
            developmentCosts: DevelopmentCosts::from($input['developmentCosts']),
        );
    }
}
