<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data;

use App\Calculators\PropertyDevelopmentFundingWorksheet\Requests\PropertyDevelopmentFundingWorksheetRequest;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\LaravelData\Optional;

class Input extends Data
{
    public function __construct(
        public Optional|string|null $businessId,
        public Optional|string|null $calculatorName,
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
            businessId: $request->optional('businessId'),
            calculatorName: $request->optional('calculatorName'),
            address: $request->input('address'),
            description: $request->input('description'),
            sellingPercentage: $request->float('sellingPercentage'),
            totalPresales: Money::make($request->input('totalPresales')),
            properties: PropertyData::collection($request->collect('properties')),
            developmentCosts: DevelopmentCosts::from($request->input('developmentCosts')),
        );
    }
}
