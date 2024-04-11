<?php

declare(strict_types=1);

use App\Calculators\FinancialScorecard\Data\Period;
use App\Calculators\FinancialScorecard\Enums\DataType;
use App\Http\Controllers\Api\Calculators\AnnualiseFinancialPeriodController;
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
            'totalIncomeExpenseAdjustments' => 12_000,
            'ownersSalaryAdjustments' => 30_000,
            'dividends' => 5_000,
        ])
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->toHaveDataStructure(Period::class));
    });

    it('validates financial calculator input data', function ($payload, $fields) {
        test()->travelTo('2024-04-09 15:45:00');

        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.annualise-financial-period'), $payload)
            ->assertBadRequest()
            ->tap(fn (TestResponse $response) => expect($response->json('fields'))->toMatchArray($fields));
    })->with([
        'Bad year' => [
            [
                'year' => '2022',
                'dataType' => DataType::Interim->value,
                'numberOfMonths' => '3',
                'operatingRevenue' => 100_000,
                'costOfGoodsSold' => 40_000,
                'taxPaid' => 15_000,
                'netProfitBeforeTax' => 60_000,
                'interestPaid' => 0,
                'depreciationAmount' => 8_000,
                'totalIncomeExpenseAdjustments' => 12_000,
                'ownersSalaryAdjustments' => 30_000,
                'dividends' => 5_000,
            ],
            ['year'],
        ],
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
                'totalIncomeExpenseAdjustments' => 12_000,
                'ownersSalaryAdjustments' => 30_000,
                'dividends' => 5_000,
            ],
            ['dataType'],
        ],
        'Bad number of months' => [
            [
                'year' => '2023',
                'dataType' => DataType::Interim->value,
                'numberOfMonths' => '12',
                'operatingRevenue' => 100_000,
                'costOfGoodsSold' => 40_000,
                'taxPaid' => 15_000,
                'netProfitBeforeTax' => 60_000,
                'interestPaid' => 0,
                'depreciationAmount' => 8_000,
                'totalIncomeExpenseAdjustments' => 12_000,
                'ownersSalaryAdjustments' => 30_000,
                'dividends' => 5_000,
            ],
            ['numberOfMonths'],
        ],
    ]);
});
