<?php

declare(strict_types=1);

use App\Calculators\FinancialScorecards\Controllers\CalculateFinancialScorecardController;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

beforeEach(function () {
    test()->travelTo('2024-04-08 16:30:00');
});

describe(CalculateFinancialScorecardController::class, function () {
    it('authenticates the financial scorecard endpoint', function () {
        postJson(route('api.v2.calculators.financial-scorecard'))
            ->assertUnauthorized();
    });

    it('returns financial scorecard output', function () {
        Passport::actingAs(test()->resolveActor('user'));

        postJson(route('api.v2.calculators.financial-scorecard'), [
            'businessName' => "Mike's Crayon Emporium",
            'businessId' => 'something maybe an abn?',
            'description' => 'something maybe an abn?',
            'toYear' => '2021',
            'numberOfPeriods' => '1',
            'periodType' => PeriodType::Financial->value,
            'periods' => [
                [
                    'year' => '2021',
                    'dataType' => DataType::Draft->value,
                    'numberOfMonths' => '12',
                    'operatingRevenue' => 5_000_000,
                    'costOfGoodsSold' => 1_475_000,
                    'netProfitBeforeTax' => 780_000,
                    'taxPaid' => 175_000,
                    'interestPaid' => 82_000,
                    'depreciationAmount' => 12_544,
                    'totalIncomeExpenseAdjustments' => -23_000,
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
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->toMatchSnapshot());
    });

    it('validates financial calculator input data', function ($payload, $fields) {
        Passport::actingAs(test()->resolveActor('user'));

        postJson(route('api.v2.calculators.financial-scorecard'), $payload)
            ->assertBadRequest()
            ->tap(fn (TestResponse $response) => expect($response->json('fields'))->toMatchArray($fields));
    })->with([
        'Bad year' => [
            [
                'businessName' => "Mike's Crayon Emporium",
                'businessId' => 'something maybe an abn?',
                'description' => '',
                'toYear' => '2024',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'periods' => [
                    [
                        'year' => '1999',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 5_000_000,
                        'costOfGoodsSold' => 1_475_000,
                        'netProfitBeforeTax' => 780_000,
                        'taxPaid' => 175_000,
                        'interestPaid' => 82_000,
                        'depreciationAmount' => 12_544,
                        'totalIncomeExpenseAdjustments' => -23_000,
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
            ],
            ['periods.0.year'],
        ],
        'Bad balance sheet months' => [
            [
                'businessName' => "Mike's Crayon Emporium",
                'businessId' => 'something maybe an abn?',
                'numberOfPeriods' => '1',
                'periodType' => PeriodType::Financial->value,
                'periods' => [
                    [
                        'year' => '2020',
                        'dataType' => DataType::Draft->value,
                        'numberOfMonths' => '12',
                        'operatingRevenue' => 5_000_000,
                        'costOfGoodsSold' => 1_475_000,
                        'netProfitBeforeTax' => 780_000,
                        'taxPaid' => 175_000,
                        'interestPaid' => 82_000,
                        'depreciationAmount' => 12_544,
                        'totalIncomeExpenseAdjustments' => -23_000,
                        'ownersSalaryAdjustments' => -150_000,
                        'dividends' => 125_000,
                        'balanceSheet' => [
                            'numberOfMonths' => '0',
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
            ],
            ['periods.0.balanceSheet.numberOfMonths'],
        ],
        'missing period' => [
            [
                'businessName' => '',
                'businessId' => '',
                'description' => '',
                'toYear' => '2021',
                'numberOfPeriods' => '0',
                'periodType' => PeriodType::Financial->value,
            ],
            ['periods'],
        ],
    ]);

    it('calculates with an empty scorecard', function () {
        Passport::actingAs(test()->resolveActor('user'));

        postJson(route('api.v2.calculators.financial-scorecard'), [
            'businessName' => '',
            'businessId' => '',
            'description' => '',
            'toYear' => '2021',
            'numberOfPeriods' => '0',
            'periodType' => PeriodType::Financial->value,
            'periods' => [],
        ])
            ->assertOk();
    });
});
