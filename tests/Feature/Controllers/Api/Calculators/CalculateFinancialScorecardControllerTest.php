<?php

declare(strict_types=1);

use App\Calculators\FinancialScorecards\Controllers\CalculateFinancialScorecardController;
use App\Calculators\FinancialScorecards\Data\Scorecard;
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
            'collectedIncomeExpenseAdjustments' => [
                [
                    'id' => 'income-adjustment-1',
                    'description' => 'my first income adjustment',
                    'periods' => [
                        [
                            'year' => '2020',
                            'amount' => '50',
                        ],
                        [
                            'year' => '2021',
                            'amount' => '666',
                        ],
                    ],
                ],
                [
                    'id' => 'income-adjustment-2',
                    'description' => 'my second income adjustment',
                    'periods' => [
                        [
                            'year' => '2020',
                            'amount' => '-200',
                        ],
                        [
                            'year' => '2021',
                            'amount' => '-66',
                        ],
                    ],
                ],
            ],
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
                    'amortisationAmount' => 666,
                    'ownersSalaryAdjustments' => -150_000,
                    'dividends' => 125_000,
                    'incomeExpenseAdjustments' => [
                        [
                            'id' => 'income-adjustment-1',
                            'description' => 'my first income adjustment',
                            'amount' => '600',
                        ],
                    ],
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
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(Scorecard::class)
                ->and($response->json())
                ->businessName->toEqual("Mike's Crayon Emporium")
                ->businessId->toEqual('something maybe an abn?')
                ->description->toEqual('something maybe an abn?')
                ->numberOfPeriods->toEqual(1)
                ->periodType->toEqual(PeriodType::Financial->value)
                ->toYear->toEqual('2021')
                ->periods->toHaveCount(1)
                ->and($response->json('periods.0'))
                ->year->toEqual('2021')
                ->operatingRevenue->value->toEqual(5_000_000)
                ->costOfGoodsSold->value->toEqual(1_475_000)
                ->netProfitBeforeTax->value->toEqual(780_000)
                ->taxPaid->value->toEqual(175_000)
                ->interestPaid->value->toEqual(82_000)
                ->depreciationAmount->value->toEqual(12_544)
                ->amortisationAmount->value->toEqual(666)
                ->totalIncomeExpenseAdjustments->value->toEqual(600)
                ->ownersSalaryAdjustments->value->toEqual(-150_000)
                ->dividends->value->toEqual(125_000)
                ->balanceSheet->numberOfMonths->toEqual(12)
                ->balanceSheet->cash->value->toEqual(56_338)
                ->balanceSheet->accountsReceivable->value->toEqual(410_000)
                ->balanceSheet->inventory->value->toEqual(230_000)
                ->balanceSheet->fixedAssets->value->toEqual(45_000)
                ->balanceSheet->totalAssets->value->toEqual(3_371_082)
                ->balanceSheet->totalCurrentAssets->value->toEqual(800_000)
                ->balanceSheet->accountsPayable->value->toEqual(275_000)
                ->balanceSheet->totalLiabilities->value->toEqual(2_800_000)
                ->balanceSheet->totalCurrentLiabilities->value->toEqual(425_000)
                ->lending->currentLoans->value->toEqual(100_000)
                ->lending->nonCurrentLoans->value->toEqual(1_800_000)
            );
    });

    it('validates financial calculator input data', function ($payload, $fields) {
        Passport::actingAs(test()->resolveActor('user'));

        postJson(route('api.v2.calculators.financial-scorecard'), $payload)
            ->assertUnprocessable()
            ->tap(fn (TestResponse $response) => expect(array_keys($response->json('errors')))->toMatchArray($fields));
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
                        'amortisationAmount' => 666,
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
                        'amortisationAmount' => 666,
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

    it('allows empty income expense adjustments', function (array $incomeExpenseAdjustments) {
        Passport::actingAs(test()->resolveActor('user'));

        postJson(route('api.v2.calculators.financial-scorecard'), [
            'businessName' => 'Test Business',
            'businessId' => '123',
            'description' => 'this is description',
            'toYear' => '2021',
            'numberOfPeriods' => '1',
            'periodType' => PeriodType::Financial->value,
            'collectedIncomeExpenseAdjustments' => [],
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
                    'amortisationAmount' => 0,
                    'incomeExpenseAdjustments' => $incomeExpenseAdjustments,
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
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(Scorecard::class)
                ->and($response->json())
                ->incomeExpenseAdjustments->{0}->description->toBeNull()
                ->incomeExpenseAdjustments->{0}->amount->toBeNull()
                ->totalIncomeExpenseAdjustments->value->toEqual(0)
            );
    })->with([
        'Empty description and amount' => [
            [
                [
                    'id' => '123',
                    'description' => '',
                    'amount' => '',
                ],
            ],
        ],
        'Empty incomeExpenseAdjustments' => [[]],
    ]);

    it('returns the new fields of financial scorecard', function () {
        Passport::actingAs(test()->resolveActor('user'));

        postJson(route('api.v2.calculators.financial-scorecard'), [
            'businessName' => 'Test Business',
            'businessId' => '123',
            'description' => 'this is description',
            'toYear' => '2021',
            'numberOfPeriods' => '1',
            'periodType' => PeriodType::Financial->value,
            'collectedIncomeExpenseAdjustments' => [
                [
                    'id' => 'income-adjustment-1',
                    'description' => 'my first income adjustment',
                    'periods' => [
                        [
                            'year' => '2020',
                            'amount' => '10',
                        ],
                        [
                            'year' => '2021',
                            'amount' => '10',
                        ],
                    ],
                ],
                [
                    'id' => 'income-adjustment-2',
                    'description' => 'my second income adjustment',
                    'periods' => [
                        [
                            'year' => '2021',
                            'amount' => '10',
                        ],
                    ],
                ],
            ],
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
                    'depreciationAmount' => 11_544,
                    'amortisationAmount' => 1_000,
                    'ownersSalaryAdjustments' => -150_000,
                    'incomeExpenseAdjustments' => [
                        [
                            'id' => 'income-adjustment-1',
                            'description' => 'my first income adjustment',
                            'amount' => '10',
                        ],
                    ],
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
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(Scorecard::class)
                ->and($response->json())
                ->periods->{0}->totalIncomeExpenseAdjustments->value->toEqual(10)
                ->periods->{0}->amortisationAmount->value->toEqual(1_000)
                ->periods->{0}->ebitda->value->toEqual(874_554)
                ->periods->toHaveCount(1)
            );
    });
});
