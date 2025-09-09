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
use App\Insights\Data\AccountInsight;
use App\Insights\Data\AddressInsight;
use App\Insights\Data\CreditInformationInsight;
use App\Insights\Data\DriversLicenceInsight;
use App\Insights\Data\EmploymentInsight;
use App\Insights\Enums\InsightType;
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
            InsightType::Account->morphMapKey() => AccountInsight::class,
            InsightType::Address->morphMapKey() => AddressInsight::class,
            InsightType::CreditInformation->morphMapKey() => CreditInformationInsight::class,
            InsightType::DriversLicence->morphMapKey() => DriversLicenceInsight::class,
            InsightType::Employment->morphMapKey() => EmploymentInsight::class,
        ]);
    }
}
