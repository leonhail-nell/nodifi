<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Facilities;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CalculateScenarioFacilityRepaymentsData extends Data
{
    public function __construct(
        public readonly Money $additionalFunds,
        public readonly CalculateScenarioFacilityRepaymentData|Optional $existing,
        public readonly CalculateScenarioFacilityRepaymentData|Optional $proposed,
    ) {}

    public static function make(
        Money $additionalFunds,
        ?CalculateScenarioFacilityRepaymentData $existing,
        ?CalculateScenarioFacilityRepaymentData $proposed,
    ): self {
        return new self(
            additionalFunds: $additionalFunds,
            existing: $existing ?: Optional::create(),
            proposed: $proposed ?: Optional::create(),
        );
    }
}
