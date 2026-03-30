<?php

declare(strict_types=1);

use App\Calculators\FinancialScorecards\Controllers\AnnualiseFinancialPeriodController;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Enums\DataType;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(AnnualiseFinancialPeriodController::class, function () {
    it('authenticates the annualise financial period endpoint', function () {
        postJson(route('api.v2.calculators.annualise-financial-period'))
            ->assertUnauthorized();
    });

    it('returns financial scorecard output', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.annualise-financial-period'), [
            'year' => '2024',
            'dataType' => DataType::Interim->value,
            'numberOfMonths' => '3',
            'operatingRevenue' => 100_000,
            'costOfGoodsSold' => 40_000,
            'taxPaid' => 15_000,
            'netProfitBeforeTax' => 60_000,
            'interestPaid' => 0,
            'depreciationAmount' => 8_000,
            'amortisationAmount' => 0,
            'ownersSalaryAdjustments' => 30_000,
            'dividends' => 5_000,
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->toHaveDataStructure(Period::class));
    });

    it('returns manually overridden annualised output', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.annualise-financial-period'), [
            'year' => '2024',
            'dataType' => DataType::Annualised->value,
            'numberOfMonths' => '12',
            'operatingRevenue' => 200_000,
            'costOfGoodsSold' => 70_000,
            'taxPaid' => 25_000,
            'netProfitBeforeTax' => 90_000,
            'interestPaid' => 100,
            'depreciationAmount' => 8_000,
            'amortisationAmount' => 0,
            'incomeExpenseAdjustments' => [
                [
                    'id' => '1',
                    'description' => 'Rent',
                    'amount' => 6_000,
                ],
                [
                    'id' => '2',
                    'description' => 'Insurance',
                    'amount' => 6_000,
                ],
            ],
            'ownersSalaryAdjustments' => 30_000,
            'dividends' => 5_000,
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(Period::class)
                ->and($response->json())
                ->operatingRevenue->value->toEqual(200_000)
                ->costOfGoodsSold->value->toEqual(70_000)
                ->taxPaid->value->toEqual(25_000)
                ->netProfitBeforeTax->value->toEqual(90_000)
                ->interestPaid->value->toEqual(100)
                ->depreciationAmount->value->toEqual(8_000)
                ->totalIncomeExpenseAdjustments->value->toEqual(12_000)
                ->ownersSalaryAdjustments->value->toEqual(30_000)
                ->dividends->value->toEqual(5_000)
                ->ebitda->value->toEqual(110_100)
                ->netProfitAfterTax->value->toEqual(65_000)
                ->grossProfit->value->toEqual(130_000)
                ->grossMargin->toEqual(65.0)
            );
    });

    it('validates financial calculator input data', function ($payload, $fields) {
        test()->travelTo('2024-04-09 15:45:00');

        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.annualise-financial-period'), $payload)
            ->assertUnprocessable()
            ->tap(fn (TestResponse $response) => expect(array_keys($response->json('errors')))->toMatchArray($fields));
    })->with([
        'Bad data type' => [
            [
                'year' => '2023',
                'dataType' => DataType::Draft->value,
                'numberOfMonths' => '3',
                'operatingRevenue' => 100_000,
                'costOfGoodsSold' => 40_000,
                'taxPaid' => 15_000,
                'netProfitBeforeTax' => 60_000,
                'interestPaid' => 0,
                'depreciationAmount' => 8_000,
                'amortisationAmount' => 0,
                'ownersSalaryAdjustments' => 30_000,
                'dividends' => 5_000,
            ],
            ['dataType'],
        ],
        'Bad number of months' => [
            [
                'year' => '2023',
                'dataType' => DataType::Interim->value,
                'numberOfMonths' => '13',
                'operatingRevenue' => 100_000,
                'costOfGoodsSold' => 40_000,
                'taxPaid' => 15_000,
                'netProfitBeforeTax' => 60_000,
                'interestPaid' => 0,
                'depreciationAmount' => 8_000,
                'amortisationAmount' => 0,
                'ownersSalaryAdjustments' => 30_000,
                'dividends' => 5_000,
            ],
            ['numberOfMonths'],
        ],
    ]);

    it('allows empty income expense adjustments', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.annualise-financial-period'), [
            'year' => '2024',
            'dataType' => DataType::Annualised->value,
            'numberOfMonths' => '12',
            'operatingRevenue' => 200_000,
            'costOfGoodsSold' => 70_000,
            'taxPaid' => 25_000,
            'netProfitBeforeTax' => 90_000,
            'interestPaid' => 100,
            'depreciationAmount' => 8_000,
            'amortisationAmount' => 0,
            'incomeExpenseAdjustments' => [[
                'id' => '123',
                'description' => '',
                'amount' => '',
            ]],
            'ownersSalaryAdjustments' => 30_000,
            'dividends' => 5_000,
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(Period::class)
                ->and($response->json())
                ->incomeExpenseAdjustments->{0}->description->toBe('')
                ->incomeExpenseAdjustments->{0}->amount->toBeNull()
                ->totalIncomeExpenseAdjustments->value->toEqual(0)
            );
    });

    it('returns the new fields added in annualisation', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.annualise-financial-period'), [
            'year' => '2024',
            'dataType' => DataType::Interim->value,
            'numberOfMonths' => '3',
            'operatingRevenue' => 200_000,
            'costOfGoodsSold' => 70_000,
            'taxPaid' => 25_000,
            'netProfitBeforeTax' => 90_000,
            'interestPaid' => 100,
            'depreciationAmount' => 8_000,
            'amortisationAmount' => 1_000,
            'incomeExpenseAdjustments' => [
                [
                    'id' => '1',
                    'description' => 'Rent',
                    'amount' => 2_000,
                ],
                [
                    'id' => '2',
                    'description' => 'Insurance',
                    'amount' => 3_000,
                ],
            ],
            'ownersSalaryAdjustments' => 30_000,
            'dividends' => 5_000,
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->toHaveDataStructure(Period::class)
                ->and($response->json())
                ->depreciationAmount->value->toEqual(32_000)
                ->amortisationAmount->value->toEqual(4_000)
                ->incomeExpenseAdjustments->{0}->description->toBe('Rent')
                ->incomeExpenseAdjustments->{0}->amount->value->toEqual(8_000)
                ->incomeExpenseAdjustments->{1}->description->toBe('Insurance')
                ->incomeExpenseAdjustments->{1}->amount->value->toEqual(12_000)
                ->ebitda->value->toEqual(41_6400)
                ->totalIncomeExpenseAdjustments->value->toEqual(20_000)
            );
    });
});
