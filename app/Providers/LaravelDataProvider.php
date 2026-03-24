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
use App\Insights\Data\CreditScoreInsight;
use App\Insights\Data\DriversLicenceInsight;
use App\Insights\Data\EmploymentInsight;
use App\Insights\Data\TraceInputs\ConverseWithBedrockInputData;
use App\Insights\Data\TraceInputs\DecomposeQueryInputData;
use App\Insights\Data\TraceInputs\LaravelAgentInputData;
use App\Insights\Data\TraceInputs\RetrieveQueriesInputData;
use App\Insights\Data\TraceInputs\UserQueryInputData;
use App\Insights\Data\TraceOutputs\ConverseWithBedrockOutputData;
use App\Insights\Data\TraceOutputs\DecomposeQueryOutputData;
use App\Insights\Data\TraceOutputs\FailedStepOutputData;
use App\Insights\Data\TraceOutputs\LaravelAgentOutputData;
use App\Insights\Data\TraceOutputs\RetrieveQueriesOutputData;
use App\Insights\Enums\InsightType;
use App\Insights\Enums\TraceStepType;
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
            InsightType::CreditScore->morphMapKey() => CreditScoreInsight::class,
            InsightType::DriversLicence->morphMapKey() => DriversLicenceInsight::class,
            InsightType::Employment->morphMapKey() => EmploymentInsight::class,
            TraceStepType::UserQuery->morphMapKey('input') => UserQueryInputData::class,
            TraceStepType::QueryDecomposition->morphMapKey('input') => DecomposeQueryInputData::class,
            TraceStepType::QueryDecomposition->morphMapKey('output') => DecomposeQueryOutputData::class,
            TraceStepType::Retrieval->morphMapKey('input') => RetrieveQueriesInputData::class,
            TraceStepType::Retrieval->morphMapKey('output') => RetrieveQueriesOutputData::class,
            TraceStepType::LlmGeneration->morphMapKey('input') => ConverseWithBedrockInputData::class,
            TraceStepType::LlmGeneration->morphMapKey('output') => ConverseWithBedrockOutputData::class,
            TraceStepType::LaravelAgent->morphMapKey('input') => LaravelAgentInputData::class,
            TraceStepType::LaravelAgent->morphMapKey('output') => LaravelAgentOutputData::class,
            'failed_step_output_data' => FailedStepOutputData::class,
        ]);
    }
}
