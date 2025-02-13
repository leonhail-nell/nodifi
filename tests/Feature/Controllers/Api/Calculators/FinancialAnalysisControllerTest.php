<?php

declare(strict_types=1);

use App\Calculators\Data\FinancialAnalysisData;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\CashFlowChart;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\FundingAndServicingChart;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Calculators\FinancialScorecards\Enums\ProfitabilityChart;
use App\Models\Application as Models;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe('Show Financial Analysis', function () {
    it('authorises display of financial analysis', function () {
        $analysis = Models\FinancialAnalysis::factory()->create();

        getJson(route('api.v2.applications.forms.discovery.financial-analysis.show', [
            'application' => $analysis->calculator->application,
            'calculator' => $analysis->calculator,
        ]))->assertUnauthorized();
    });

    it('scopes display of financial analysis', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()
            ->for(Models\Calculator::factory()->financialScorecard()->for(Models\Application::factory()->owned($user)))
            ->create();

        getJson(route('api.v2.applications.forms.discovery.financial-analysis.show', [
            'application' => Models\Application::factory()->owned($user)->create()->id,
            'calculator' => $analysis->calculator,
        ]))->assertNotFound();
    });

    it('ensures we only access a financial analysis calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->owned($user, 'owner'))
            ->has(Models\FinancialAnalysis::factory(), 'analysis')
            ->create();

        getJson(route('api.v2.applications.forms.discovery.financial-analysis.show', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]))->assertUnprocessable();
    });

    it('shows financial analysis', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()
            ->for(Models\Calculator::factory()->financialScorecard()->for(Models\Application::factory()))
            ->create();

        $analysis->calculator->application->owner()->associate($user)->save();

        getJson(route('api.v2.applications.forms.discovery.financial-analysis.show', [
            'application' => $analysis->calculator->application,
            'calculator' => $analysis->calculator,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->toHaveDataStructure(FinancialAnalysisData::class));
    });

    it('reports whether the financial analysis periods are annualised', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $scorecard = Models\Calculator::factory()->financialScorecard()
            ->for(Models\Application::factory()->owned($user))
            ->create([
                'input' => Scorecard::from([
                    'toYear' => '2024',
                    'numberOfPeriods' => '2',
                    'periodType' => PeriodType::Financial->value,
                    'periods' => [
                        [
                            'year' => '2023',
                            'dataType' => DataType::Finalised->value,
                            'numberOfMonths' => '12',
                            'operatingRevenue' => 5_000_000,
                            'costOfGoodsSold' => 1_475_000,
                            'netProfitBeforeTax' => 780_000,
                            'taxPaid' => 175_000,
                            'interestPaid' => 82_000,
                            'depreciationAmount' => 12_544,
                            'incomeExpenseAdjustments' => [
                                [
                                    'id' => '1',
                                    'description' => 'Adjustment 1',
                                    'amount' => -10_000,
                                ],
                                [
                                    'id' => '2',
                                    'description' => 'Adjustment 2',
                                    'amount' => -13_000,
                                ],
                            ],
                            'ownersSalaryAdjustments' => -150_000,
                            'dividends' => 125_000,
                        ],
                        [
                            'year' => '2024',
                            'dataType' => DataType::Annualised->value,
                            'numberOfMonths' => '12',
                            'operatingRevenue' => 5_000_000,
                            'costOfGoodsSold' => 1_475_000,
                            'netProfitBeforeTax' => 780_000,
                            'taxPaid' => 175_000,
                            'interestPaid' => 82_000,
                            'depreciationAmount' => 12_544,
                            'incomeExpenseAdjustments' => [
                                [
                                    'id' => '1',
                                    'description' => 'Adjustment 1',
                                    'amount' => -10_000,
                                ],
                                [
                                    'id' => '2',
                                    'description' => 'Adjustment 2',
                                    'amount' => -13_000,
                                ],
                            ],
                            'ownersSalaryAdjustments' => -150_000,
                            'dividends' => 125_000,
                        ],
                    ],
                ]),
            ]);

        $analysis = Models\FinancialAnalysis::factory()
            ->for($scorecard)
            ->create();

        $analysis->calculator->application->owner()->associate($user)->save();

        getJson(route('api.v2.applications.forms.discovery.financial-analysis.show', [
            'application' => $analysis->calculator->application,
            'calculator' => $analysis->calculator,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(FinancialAnalysisData::class)
                ->and($response->json())
                // Annualised period
                ->profitability->data->{1}->period2->dataType->not->toBe(DataType::Annualised->value)
                ->fundingAndServicing->data->{1}->isAnnualised->toBeFalse()
                ->businessValue->data->{1}->isAnnualised->toBeFalse()
                ->cashFlow->cashFlowData->{1}->period2->dataType->not->toBe(DataType::Annualised->value)
                ->cashFlow->cashRatioData->{1}->isAnnualised->toBeFalse()
                ->profitability->data->{0}->period2->dataType->toBe(DataType::Annualised->value)
                ->fundingAndServicing->data->{0}->isAnnualised->toBeTrue()
                ->businessValue->data->{0}->isAnnualised->toBeTrue()
                ->cashFlow->cashFlowData->{0}->period2->dataType->toBe(DataType::Annualised->value)
                ->cashFlow->cashRatioData->{0}->isAnnualised->toBeTrue()
            );
    });
});

describe('Update Financial Analysis', function () {
    it('authorises updating financial analysis', function () {
        $analysis = Models\FinancialAnalysis::factory()->create();

        patchJson(route('api.v2.applications.forms.discovery.financial-analysis.update', [
            'application' => $analysis->calculator->application,
            'calculator' => $analysis->calculator,
        ]))->assertUnauthorized();
    });

    it('ensures user can access the financial analysis', function () {
        Passport::actingAs(test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()->for(
            Models\Calculator::factory()->financialScorecard()
        )->create();

        patchJson(route('api.v2.applications.forms.discovery.financial-analysis.update', [
            'application' => $analysis->calculator->application,
            'calculator' => $analysis->calculator,
        ]))->assertForbidden();
    });

    it('scopes update of financial analysis', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()
            ->for(Models\Calculator::factory()->financialScorecard()->for(Models\Application::factory()->owned($user)))
            ->create();

        patchJson(route('api.v2.applications.forms.discovery.financial-analysis.update', [
            'application' => Models\Application::factory()->owned($user)->create()->id,
            'calculator' => $analysis->calculator,
        ]))->assertNotFound();
    });

    it('ensures we can only update a financial scorecard calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Models\Calculator::factory()
            ->for(Models\Application::factory()->owned($user, 'owner'))
            ->has(Models\FinancialAnalysis::factory(), 'analysis')
            ->create();

        patchJson(route('api.v2.applications.forms.discovery.financial-analysis.update', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]))->assertUnprocessable();
    });

    it('can update a financial analysis record', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()->for(
            Models\Calculator::factory()->financialScorecard()
        )->create();
        $analysis->calculator->application->owner()->associate($user)->save();

        patchJson(route('api.v2.applications.forms.discovery.financial-analysis.update', [
            'application' => $analysis->calculator->application,
            'calculator' => $analysis->calculator,
        ]), [
            'profitabilityCharts' => [
                ProfitabilityChart::RevenueGrowthPercentage,
            ],
            'profitabilityComments' => 'This is profitability commentary',
            'cashFlowCharts' => [
                CashFlowChart::ReceivableDays,
            ],
            'cashFlowComments' => 'This is cash flow commentary',
            'fundingAndServicingCharts' => [
                FundingAndServicingChart::DebtToAssets,
            ],
            'fundingAndServicingComments' => 'This is funding and servicing commentary',
            'businessValue' => 'This is the business value',
            'industryAnalysis' => 'This is the industry analysis',
            'observations' => 'These are the observations',
            'earningsMultiple' => [
                [
                    'year' => '2021',
                    'ebitdaMultiplier' => '5.0',
                ],
            ],
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->toHaveDataStructure(FinancialAnalysisData::class));

        expect($analysis->fresh())
            ->profitability_charts->toMatchArray([
                ProfitabilityChart::RevenueGrowthPercentage,
            ])
            ->profitability_comments->toBe('This is profitability commentary')
            ->cash_flow_charts->toMatchArray([
                CashFlowChart::ReceivableDays,
            ])
            ->cash_flow_comments->toBe('This is cash flow commentary')
            ->funding_and_servicing_charts->toMatchArray([
                FundingAndServicingChart::DebtToAssets,
            ])
            ->funding_and_servicing_comments->toBe('This is funding and servicing commentary')
            ->business_value->toBe('This is the business value')
            ->industry_analysis->toBe('This is the industry analysis')
            ->observations->toBe('These are the observations')
            ->earnings_multiple->toMatchArray([
                [
                    'year' => '2021',
                    'ebitda_multiplier' => '5.0',
                ],
            ]);
    });

    it('can partially update a financial analysis record', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()->for(
            Models\Calculator::factory()->financialScorecard()
        )->create([
            'profitability_charts' => [],
            'profitability_comments' => 'My comments on profitability are subject to change',
            'cash_flow_charts' => [
                CashFlowChart::ReceivableDays->value,
            ],
            'cash_flow_comments' => 'These comments will never change',
            'funding_and_servicing_charts' => [
                FundingAndServicingChart::DebtToAssets->value,
            ],
        ]);

        $analysis->calculator->application->owner()->associate($user)->save();

        patchJson(route('api.v2.applications.forms.discovery.financial-analysis.update', [
            'application' => $analysis->calculator->application,
            'calculator' => $analysis->calculator,
        ]), [
            'profitabilityCharts' => [
                ProfitabilityChart::RevenueGrowthPercentage,
            ],
            'profitabilityComments' => 'This is profitability commentary',
            'fundingAndServicingCharts' => [],
        ])
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructure(FinancialAnalysisData::class)
                    ->and($response->json())
                    ->profitability->charts->toMatchArray([
                        ProfitabilityChart::RevenueGrowthPercentage->value,
                    ])
                    ->profitability->comments->toBe('This is profitability commentary')
                    ->cashFlow->charts->toMatchArray([
                        CashFlowChart::ReceivableDays->value,
                    ])
                    ->cashFlow->comments->toBe('These comments will never change')
                    ->fundingAndServicing->charts->toBeEmpty();
            });

        expect($analysis->fresh())
            ->profitability_charts->toMatchArray([
                ProfitabilityChart::RevenueGrowthPercentage,
            ])
            ->profitability_comments->toBe('This is profitability commentary')
            ->cash_flow_charts->toMatchArray([
                CashFlowChart::ReceivableDays,
            ])
            ->cash_flow_comments->toBe('These comments will never change')
            ->funding_and_servicing_charts->toBeEmpty();
    });
});
