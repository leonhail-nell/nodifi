<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input as PropertyDevelopmentFundingWorksheetInput;
use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\WALE\Data\Input as WaleInput;
use App\Data\Data;
use InvalidArgumentException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
abstract class CalculatorInput extends Data
{
    public static function fromCalculatorInputRequest(
        ?array $input,
        CalculatorType $type,
    ): static|null {
        if (is_null($input)) {
            return null;
        }

        $class = match ($type) {
            CalculatorType::BusinessActivityStatement => BasCalculatorInput::class,
            CalculatorType::FinancialScorecard => Scorecard::class,
            CalculatorType::StatementOfPosition => Input::class,
            CalculatorType::PropertyDevelopmentFundingWorksheet => PropertyDevelopmentFundingWorksheetInput::class,
            CalculatorType::WeightedAverageLeaseExpiry => WaleInput::class,
            default => throw new InvalidArgumentException("Unhandled calculator type `{$type->value}`."),
        };

        return $class::from($input);
    }
}
