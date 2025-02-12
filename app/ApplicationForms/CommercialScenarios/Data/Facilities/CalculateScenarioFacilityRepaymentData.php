<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Facilities;

use App\Data\Data;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\CommercialScenarioFacilityCalculation;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CalculateScenarioFacilityRepaymentData extends Data
{
    public function __construct(
        public readonly Money $actualMonthlyRepayment,
        public readonly Money $actualAnnualRepayment,
        public readonly Money $bufferMonthlyRepayment,
        public readonly Money $bufferAnnualRepayment,
    ) {}

    public static function fromCalculation(CommercialScenarioFacilityCalculation $calculation): self
    {
        return new self(
            actualMonthlyRepayment: $calculation->actualMonthlyRepayment(),
            actualAnnualRepayment: $calculation->actualAnnualRepayment(),
            bufferMonthlyRepayment: $calculation->bufferMonthlyRepayment(),
            bufferAnnualRepayment: $calculation->bufferAnnualRepayment(),
        );
    }

    public static function tryFromCalculation(?CommercialScenarioFacilityCalculation $calculation): ?self
    {
        return filled($calculation)
            ? self::fromCalculation($calculation)
            : null;
    }
}
