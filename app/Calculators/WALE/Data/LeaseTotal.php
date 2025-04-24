<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LeaseTotal extends Data
{
    public function __construct(
        public float $areaPercentage,
        public float $annualRentPercentage,
        public float $remainingTermMonths,
    ) {}

    public static function fromLease(Lease $leaseData, BigDecimal $totalArea, Money $totalRent): self
    {
        $calculatedArea = $totalArea->isZero()
            ? $totalArea
            : BigDecimal::of($leaseData->lettableArea ?: 0)
                ->multipliedBy(100)
                ->dividedBy($totalArea, 2, RoundingMode::HALF_UP);

        return new self(
            areaPercentage: $calculatedArea->toFloat(),
            annualRentPercentage: $leaseData->annualRent?->percentageOf($totalRent)->toFloat() ?: 0,
            remainingTermMonths: BigDecimal::of($leaseData->remainingTerm ?: '0')->multipliedBy(12)->toScale(0, RoundingMode::CEILING)->toFloat(),
        );
    }
}
