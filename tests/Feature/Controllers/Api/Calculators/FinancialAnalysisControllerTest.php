<?php

declare(strict_types=1);

use App\Calculators\Data\FinancialAnalysisData;
use App\Calculators\Enum\FinancialAnalysis\CashFlowChart;
use App\Calculators\Enum\FinancialAnalysis\FundingAndServicingChart;
use App\Calculators\Enum\FinancialAnalysis\ProfitabilityChart;
use App\Models\Application as Models;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\getJson;
use function Pest\Laravel\patchJson;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe('Show Financial Analysis', function () {
    it('authorises display of financial analysis', function () {
        $analysis = Models\FinancialAnalysis::factory()->create();

        getJson(route('api.v2.calculators.financial-analysis.show', [
            'calculator' => $analysis->calculator,
            'analysis' => $analysis,
        ]))->assertUnauthorized();
    });

    it('scopes display of financial analysis', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Models\Calculator::factory()->for(Models\Application::factory())->create();
        $calculator->application->owner()->associate($user)->save();

        $analysis = Models\FinancialAnalysis::factory()->create();
        $analysis->calculator->application->owner()->associate($user)->save();

        getJson(route('api.v2.calculators.financial-analysis.show', [
            'calculator' => $calculator,
            'analysis' => $analysis,
        ]))->assertNotFound();
    });

    it('shows financial analysis', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()
            ->for(Models\Calculator::factory()->for(Models\Application::factory()))
            ->create();

        $analysis->calculator->application->owner()->associate($user)->save();

        getJson(route('api.v2.calculators.financial-analysis.show', [
            'calculator' => $analysis->calculator,
            'analysis' => $analysis,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->toHaveDataStructure(FinancialAnalysisData::class));
    });
});

describe('Create Financial Analysis', function () {
    it('authorises creating financial analysis', function () {
        $calculator = Models\Calculator::factory()->create();

        postJson(route('api.v2.calculators.financial-analysis.store', [
            'calculator' => $calculator,
        ]))->assertUnauthorized();
    });

    it('ensures user can access the calculator', function () {
        Passport::actingAs(test()->resolveActor('user'));

        $calculator = Models\Calculator::factory()->create();

        postJson(route('api.v2.calculators.financial-analysis.store', [
            'calculator' => $calculator,
        ]))->assertForbidden();
    });

    it('can create a financial analysis record', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Models\Calculator::factory()->financialScorecard()
            ->for(Models\Application::factory())
            ->create();

        $calculator->application->owner()->associate($user)->save();

        postJson(route('api.v2.calculators.financial-analysis.store', [
            'calculator' => $calculator,
            'profitability_comments' => 'this business is exceptionally profitable',
            'cash_flow_comments' => 'this business would not be profitable if it did not have good cash flow',
            'funding_and_servicing_comments' => 'honestly, i do not even know why they want funding',
            'business_value' => 'it is very bigly',
            'industry_analysis' => 'the rest of the industry does not stand a chance',
            'observations' => 'honestly i wish i came up with this idea myself',
        ]))
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructure(FinancialAnalysisData::class)
                    ->and($response->json())
                    ->profitabilityCharts->toBeEmpty()
                    ->profitabilityComments->toBe('this business is exceptionally profitable')
                    ->cashFlowCharts->toBeEmpty()
                    ->cashFlowComments->toBe('this business would not be profitable if it did not have good cash flow')
                    ->fundingAndServicingCharts->toBeEmpty()
                    ->fundingAndServicingComments->toBe('honestly, i do not even know why they want funding')
                    ->businessValue->toBe('it is very bigly')
                    ->industryAnalysis->toBe('the rest of the industry does not stand a chance')
                    ->observations->toBe('honestly i wish i came up with this idea myself');
            });

        assertDatabaseHas(Models\FinancialAnalysis::class, [
            'calculator_id' => $calculator->id,
            'profitability_comments' => 'this business is exceptionally profitable',
            'cash_flow_comments' => 'this business would not be profitable if it did not have good cash flow',
            'funding_and_servicing_comments' => 'honestly, i do not even know why they want funding',
            'business_value' => 'it is very bigly',
            'industry_analysis' => 'the rest of the industry does not stand a chance',
            'observations' => 'honestly i wish i came up with this idea myself',
        ]);
    });

    it('can create a partial financial analysis record', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Models\Calculator::factory()->financialScorecard()
            ->for(Models\Application::factory())
            ->create();

        $calculator->application->owner()->associate($user)->save();

        postJson(route('api.v2.calculators.financial-analysis.store', [
            'calculator' => $calculator,
            'industry_analysis' => 'The rest of the industry does not stand a chance',
        ]))
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructure(FinancialAnalysisData::class)
                    ->and($response->json())
                    ->profitabilityComments->toBe('')
                    ->cashFlowComments->toBe('')
                    ->fundingAndServicingComments->toBe('')
                    ->businessValue->toBe('')
                    ->industryAnalysis->toBe('The rest of the industry does not stand a chance')
                    ->observations->toBe('');
            });

        assertDatabaseHas(Models\FinancialAnalysis::class, [
            'calculator_id' => $calculator->id,
            'profitability_comments' => null,
            'cash_flow_comments' => null,
            'funding_and_servicing_comments' => null,
            'business_value' => null,
            'industry_analysis' => 'the rest of the industry does not stand a chance',
            'observations' => null,
        ]);
    });

    it('cannot create a financial analysis record if one already exists for the calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()
            ->for(Models\Calculator::factory()->financialScorecard()->for(
                Models\Application::factory()
            ))
            ->create();

        $analysis->calculator->application->owner()->associate($user)->save();

        postJson(route('api.v2.calculators.financial-analysis.store', [
            'calculator' => $analysis->calculator,
        ]))
            ->assertBadRequest()
            ->tap(fn (TestResponse $response) => expect($response->json('fields'))->toContain('calculator'));
    });

    it('can only create a financial analysis record for a financial scorecard calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Models\Calculator::factory()->for(Models\Application::factory())->create();
        $calculator->application->owner()->associate($user)->save();

        postJson(route('api.v2.calculators.financial-analysis.store', [
            'calculator' => $calculator,
        ]))
            ->assertBadRequest()
            ->tap(fn (TestResponse $response) => expect($response->json('fields'))->toContain('calculator'));
    });
});

describe('Update Financial Analysis', function () {
    it('authorises updating financial analysis', function () {
        $analysis = Models\FinancialAnalysis::factory()->create();

        patchJson(route('api.v2.calculators.financial-analysis.update', [
            'calculator' => $analysis->calculator,
            'analysis' => $analysis,
        ]))->assertUnauthorized();
    });

    it('scopes update of financial analysis', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Models\Calculator::factory()->financialScorecard()->create();
        $calculator->application->owner()->associate($user)->save();

        $analysis = Models\FinancialAnalysis::factory()->create();
        $analysis->calculator->application->owner()->associate($user)->save();

        patchJson(route('api.v2.calculators.financial-analysis.update', [
            'calculator' => $calculator,
            'analysis' => $analysis,
        ]))->assertNotFound();
    });

    it('ensures user can access the financial analysis', function () {
        Passport::actingAs(test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()->for(
            Models\Calculator::factory()->financialScorecard()
        )->create();

        patchJson(route('api.v2.calculators.financial-analysis.update', [
            'calculator' => $analysis->calculator,
            'analysis' => $analysis,
        ]))->assertForbidden();
    });

    it('can update a financial analysis record', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $analysis = Models\FinancialAnalysis::factory()->for(
            Models\Calculator::factory()->financialScorecard()
        )->create();
        $analysis->calculator->application->owner()->associate($user)->save();

        patchJson(route('api.v2.calculators.financial-analysis.update', [
            'calculator' => $analysis->calculator,
            'analysis' => $analysis,
        ]), [
            'profitability_charts' => [
                ProfitabilityChart::RevenueGrowthPercentage,
            ],
            'profitability_comments' => 'This is profitability commentary',
            'cash_flow_charts' => [
                CashFlowChart::ReceivableDays,
            ],
            'cash_flow_comments' => 'This is cash flow commentary',
            'funding_and_servicing_charts' => [
                FundingAndServicingChart::DebtToAssets,
            ],
            'funding_and_servicing_comments' => 'This is funding and servicing commentary',
            'business_value' => 'This is the business value',
            'industry_analysis' => 'This is the industry analysis',
            'observations' => 'These are the observations',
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
            ->observations->toBe('These are the observations');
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

        patchJson(route('api.v2.calculators.financial-analysis.update', [
            'calculator' => $analysis->calculator,
            'analysis' => $analysis,
        ]), [
            'profitability_charts' => [
                ProfitabilityChart::RevenueGrowthPercentage,
            ],
            'profitability_comments' => 'This is profitability commentary',
            'funding_and_servicing_charts' => [],
        ])
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructure(FinancialAnalysisData::class)
                    ->and($response->json())
                    ->profitabilityCharts->toMatchArray([
                        ProfitabilityChart::RevenueGrowthPercentage->value,
                    ])
                    ->profitabilityComments->toBe('This is profitability commentary')
                    ->cashFlowCharts->toMatchArray([
                        CashFlowChart::ReceivableDays->value,
                    ])
                    ->cashFlowComments->toBe('These comments will never change')
                    ->fundingAndServicingCharts->toBeEmpty();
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
