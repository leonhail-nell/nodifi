<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Data\Output;
use App\Data\Data;
use App\Models\Application\Calculator;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CalculatorOutput extends Data
{
    public static function fromCalculator(Calculator $calculator): ?self
    {
        return match ($calculator->type) {
            CalculatorType::AmortisationCalculator => match (true) {
                $calculator->isForLoan() => Output::fromLoanAndCalculator($calculator),
                default => Output::fromCalculator($calculator),
            },
            default => null,
        };
    }
}
