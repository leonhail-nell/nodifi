<?php

declare(strict_types=1);

use App\Calculators\Data\FinancialAnalysis\BusinessValueData;
use App\Calculators\FinancialScorecards\Controllers\CalculateIndicativeValuation;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(CalculateIndicativeValuation::class, function () {
    it('authorises calculation of indicative valuation', function () {
        $calculator = Calculator::factory()->financialScorecard()->create();

        postJson(route('api.v2.applications.forms.discovery.calculate-indicative-valuation', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'periods' => [
                [
                    'year' => '2021',
                    'ebitdaMultiplier' => '5.0',
                ],
            ],
        ])->assertUnauthorized();
    });

    it('scopes indicative valuation calculation', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();
        $calculator = Calculator::factory()->financialScorecard()->create();

        postJson(route('api.v2.applications.forms.discovery.calculate-indicative-valuation', [
            'application' => $application,
            'calculator' => $calculator,
        ]), [
            'periods' => [
                [
                    'year' => '2021',
                    'ebitdaMultiplier' => '5.0',
                ],
            ],
        ])->assertNotFound();
    });

    it('ensures we only access a financial scorecard calculator', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Calculator::factory()->for(Application::factory()->owned($user))->create();

        postJson(route('api.v2.applications.forms.discovery.calculate-indicative-valuation', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'periods' => [
                [
                    'year' => '2021',
                    'ebitdaMultiplier' => '5.0',
                ],
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('calculator');
    });

    it('calculates indicative valuation', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Calculator::factory()
            ->financialScorecard()
            ->for(Application::factory()->owned($user))
            ->create();

        postJson(route('api.v2.applications.forms.discovery.calculate-indicative-valuation', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'periods' => [
                [
                    'year' => '2021',
                    'ebitdaMultiplier' => '5',
                ],
            ],
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(BusinessValueData::class)
                ->and($response->json('data'))
                ->{0}->indicativeValuation->value->toEqual(4_257_720)
            );
    });

    it('can calculate an indicative valuation for projected year', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $calculator = Calculator::factory()
            ->financialScorecard()
            ->for(Application::factory()->owned($user))
            ->create([
                'input' => Scorecard::from([
                    'toYear' => '2300',
                    'numberOfPeriods' => '1',
                    'periodType' => PeriodType::Financial->value,
                    'periods' => [
                        [
                            'year' => '2300',
                            'dataType' => DataType::Projected->value,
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
                                    'amount' => -23_000,
                                ],
                            ],
                            'ownersSalaryAdjustments' => -150_000,
                            'dividends' => 125_000,
                        ],
                    ],
                ]),
            ]);

        postJson(route('api.v2.applications.forms.discovery.calculate-indicative-valuation', [
            'application' => $calculator->application,
            'calculator' => $calculator,
        ]), [
            'periods' => [
                [
                    'year' => '2300',
                    'ebitdaMultiplier' => '5',
                ],
            ],
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(BusinessValueData::class)
                ->and($response->json('data'))
                ->{0}->indicativeValuation->value->toEqual(4_257_720)
            );
    });
});
