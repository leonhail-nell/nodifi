<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input as PropertyDevelopmentFundingWorksheetInput;
use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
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
    ): ?static {
        if (is_null($input)) {
            return null;
        }

        [$class, $method] = match ($type) {
            CalculatorType::BusinessActivityStatement => [BasCalculatorInput::class, 'from'],
            CalculatorType::FinancialScorecard => [Scorecard::class, 'fromArray'],
            CalculatorType::StatementOfPosition => [Input::class, 'from'],
            CalculatorType::PropertyDevelopmentFundingWorksheet => [PropertyDevelopmentFundingWorksheetInput::class, 'from'],
            CalculatorType::WeightedAverageLeaseExpiry => [WaleInput::class, 'from'],
            CalculatorType::AmortisationCalculator => [AmortisationFormData::class, 'fromArray'],
            default => throw new InvalidArgumentException("Unhandled calculator type `{$type->value}`."),
        };

        return call_user_func([$class, $method], $input);
    }
}
