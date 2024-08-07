<?php

declare(strict_types=1);

namespace App\Providers;

use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input as PropertyDevelopmentFundingWorksheetInput;
use App\Calculators\StatementsOfPosition\Data\Input as StatementOfPositionInput;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\WALE\Data\Input as WaleInput;
use Illuminate\Support\ServiceProvider;
use Spatie\LaravelData\Support\DataConfig;

class LaravelDataProvider extends ServiceProvider
{
    public function boot(): void
    {
        app(DataConfig::class)->enforceMorphMap([
            CalculatorType::BusinessActivityStatement->value => BasCalculatorInput::class,
            CalculatorType::FinancialScorecard->value => Scorecard::class,
            CalculatorType::WeightedAverageLeaseExpiry->value => WaleInput::class,
            CalculatorType::StatementOfPosition->value => StatementOfPositionInput::class,
            CalculatorType::PropertyDevelopmentFundingWorksheet->value => PropertyDevelopmentFundingWorksheetInput::class,
            CalculatorType::AmortisationCalculator->value => AmortisationFormData::class,
        ]);
    }
}
