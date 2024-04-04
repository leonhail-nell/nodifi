<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Responses;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class Output extends Data
{
    public function __construct(
        public ?BusinessData $selectedBusiness,
        public ?string $calculatorName,
        public string $address,
        public string $description,
        #[DataCollectionOf(PropertyData::class)]
        public DataCollection $properties,
        public float $sellingPercentage,
        public Money $totalPresales,
        public DevelopmentCosts $developmentCosts,
        public ?ProfitCalculations $profitCalculations,
    ) {
    }
}
