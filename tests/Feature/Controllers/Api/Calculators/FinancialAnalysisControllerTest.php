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
        ]))->assertBadRequest();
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
        ]))->assertBadRequest();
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

        patchJson(route('api.v2.applications.forms.discovery.financial-analysis.update', [
            'application' => $analysis->calculator->application,
            'calculator' => $analysis->calculator,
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
