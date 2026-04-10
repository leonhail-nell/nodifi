<?php

declare(strict_types=1);

use App\Ai\Agents\FinancialAnalysisCommentaryGenerator;
use App\Ai\Enums\FinancialAnalysisSection;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Features\FinancialAnalysisCommentary;
use App\Models\Application as Models;
use Laravel\Passport\Passport;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

beforeEach(function () {
    Feature::define(FinancialAnalysisCommentary::class, true);
});

it('returns forbidden when the feature flag is disabled', function () {
    Feature::define(FinancialAnalysisCommentary::class, false);

    Passport::actingAs($user = test()->resolveActor('user'));

    $analysis = Models\FinancialAnalysis::factory()
        ->for(Models\Calculator::factory()->financialScorecard())
        ->create();

    $analysis->calculator->application->owner()->associate($user)->save();

    postJson(route('api.v2.applications.forms.discovery.generate-financial-analysis-commentary', [
        'application' => $analysis->calculator->application->guid,
        'calculator' => $analysis->calculator->id,
        'section' => FinancialAnalysisSection::Profitability->value,
    ]))
        ->assertForbidden();
});

it('returns unprocessable when the financial analysis does not exist', function () {
    Passport::actingAs($user = test()->resolveActor('user'));

    $calculator = Models\Calculator::factory()
        ->financialScorecard()
        ->create();

    $calculator->application->owner()->associate($user)->save();

    postJson(route('api.v2.applications.forms.discovery.generate-financial-analysis-commentary', [
        'application' => $calculator->application->guid,
        'calculator' => $calculator->id,
        'section' => FinancialAnalysisSection::Profitability->value,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['analysis']);
});

it('returns unprocessable when the section has insufficient consecutive periods', function (FinancialAnalysisSection $section) {
    Passport::actingAs($user = test()->resolveActor('user'));

    $calculator = Models\Calculator::factory()
        ->financialScorecard()
        ->create([
            'input' => Scorecard::from([
                'businessName' => 'Test Business',
                'businessId' => '123',
                'toYear' => '2024',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'periods' => [
                    [
                        'year' => '2024',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 5_000_000,
                        'costOfGoodsSold' => 1_475_000,
                        'netProfitBeforeTax' => 780_000,
                        'taxPaid' => 175_000,
                        'interestPaid' => 82_000,
                        'depreciationAmount' => 12_544,
                        'ownersSalaryAdjustments' => -150_000,
                        'dividends' => 125_000,
                        'balanceSheet' => [
                            'numberOfMonths' => '12',
                            'cash' => 56_338,
                            'accountsReceivable' => 410_000,
                            'inventory' => 230_000,
                            'fixedAssets' => 45_000,
                            'totalAssets' => 3_371_082,
                            'totalCurrentAssets' => 800_000,
                            'accountsPayable' => 275_000,
                            'totalLiabilities' => 2_800_000,
                            'totalCurrentLiabilities' => 425_000,
                        ],
                        'lending' => [
                            'currentLoans' => 100_000,
                            'nonCurrentLoans' => 1_800_000,
                        ],
                    ],
                ],
            ]),
        ]);

    $calculator->application->owner()->associate($user)->save();

    Models\FinancialAnalysis::factory()
        ->for($calculator)
        ->create();

    postJson(route('api.v2.applications.forms.discovery.generate-financial-analysis-commentary', [
        'application' => $calculator->application->guid,
        'calculator' => $calculator->id,
        'section' => $section->value,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['section']);
})->with(FinancialAnalysisSection::cases());

it('returns unprocessable when non-blank periods are insufficient after excluding blank periods', function (FinancialAnalysisSection $section) {
    Passport::actingAs($user = test()->resolveActor('user'));

    $calculator = Models\Calculator::factory()
        ->financialScorecard()
        ->create([
            'input' => Scorecard::from([
                'businessName' => 'Test Business',
                'businessId' => '123',
                'toYear' => '2024',
                'numberOfPeriods' => '2',
                'periodType' => PeriodType::Financial->value,
                'periods' => [
                    [
                        'year' => '2024',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 5_000_000,
                        'costOfGoodsSold' => 1_475_000,
                        'netProfitBeforeTax' => 780_000,
                        'taxPaid' => 175_000,
                        'interestPaid' => 82_000,
                        'depreciationAmount' => 12_544,
                        'ownersSalaryAdjustments' => -150_000,
                        'dividends' => 125_000,
                        'balanceSheet' => [
                            'numberOfMonths' => '12',
                            'cash' => 56_338,
                            'accountsReceivable' => 410_000,
                            'inventory' => 230_000,
                            'fixedAssets' => 45_000,
                            'totalAssets' => 3_371_082,
                            'totalCurrentAssets' => 800_000,
                            'accountsPayable' => 275_000,
                            'totalLiabilities' => 2_800_000,
                            'totalCurrentLiabilities' => 425_000,
                        ],
                        'lending' => [
                            'currentLoans' => 100_000,
                            'nonCurrentLoans' => 1_800_000,
                        ],
                    ],
                    [
                        'year' => '2023',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 0,
                        'costOfGoodsSold' => 0,
                        'netProfitBeforeTax' => 0,
                        'taxPaid' => 0,
                        'interestPaid' => 0,
                        'depreciationAmount' => 0,
                        'ownersSalaryAdjustments' => 0,
                        'dividends' => 0,
                    ],
                ],
            ]),
        ]);

    $calculator->application->owner()->associate($user)->save();

    Models\FinancialAnalysis::factory()
        ->for($calculator)
        ->create();

    postJson(route('api.v2.applications.forms.discovery.generate-financial-analysis-commentary', [
        'application' => $calculator->application->guid,
        'calculator' => $calculator->id,
        'section' => $section->value,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['section']);
})->with(FinancialAnalysisSection::cases());

it('streams commentary when the section has consecutive periods', function (FinancialAnalysisSection $section) {
    Passport::actingAs($user = test()->resolveActor('user'));

    FinancialAnalysisCommentaryGenerator::fake([
        'Generated commentary for '.$section->toLabel(),
    ]);

    $analysis = Models\FinancialAnalysis::factory()
        ->for(Models\Calculator::factory()->financialScorecard())
        ->create();

    $analysis->calculator->application->owner()->associate($user)->save();

    postJson(route('api.v2.applications.forms.discovery.generate-financial-analysis-commentary', [
        'application' => $analysis->calculator->application->guid,
        'calculator' => $analysis->calculator->id,
        'section' => $section->value,
    ]))
        ->assertOk()
        ->assertHeader('Content-Type', 'text/event-stream; charset=utf-8')
        ->assertHeader('x-vercel-ai-ui-message-stream', 'v1');
})->with(FinancialAnalysisSection::cases());
