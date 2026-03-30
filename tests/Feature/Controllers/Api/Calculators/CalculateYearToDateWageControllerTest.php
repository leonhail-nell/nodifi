<?php

declare(strict_types=1);

use App\Calculators\YearToDateWages\Controllers\CalculateYearToDateWageController;
use App\Calculators\YearToDateWages\Enums\Frequency;
use App\Calculators\YearToDateWages\Enums\Type;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(CalculateYearToDateWageController::class, function () {
    it('authenticates the year to date wage endpoint', function () {
        postJson(
            route('api.v2.calculators.ytd-wage')
        )->assertUnauthorized();
    });

    it('validates form inputs with null values', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.ytd-wage'), [
                'frequency' => null,
                'type' => null,
                'financial_year_start' => null,
                'paid_to_date' => null,
                'income' => null,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'frequency',
                'type',
                'financial_year_start',
                'paid_to_date',
                'income',
            );
    });

    it('validates form inputs with bad request', function () {
        Date::setTestNow('2024-07-26');

        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.ytd-wage'), [
                'frequency' => 'BAD DATA',
                'type' => 'Gross',
                'financial_year_start' => '2023',
                'paid_to_date' => 'BAD DATA',
                'income' => 12345,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'frequency',
                'paid_to_date',
            );
    });

    it('returns YTD wage output data', function (
        string $frequency,
        string $type,
        string $financialYearStart,
        string $paidTodate,
        float $income,
        string $amountPerCycle,
        string $annualisedAmount,
        string $ytdMonthly,
    ) {
        Date::setTestNow('2024-07-26');

        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.ytd-wage'), [
                'frequency' => $frequency,
                'type' => $type,
                'financial_year_start' => $financialYearStart,
                'paid_to_date' => $paidTodate,
                'income' => $income,
            ]
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->assertJson(fn (AssertableJson $json) => $json
                    ->whereContains('data.amountPerCycle.value', $amountPerCycle)
                    ->whereContains('data.annualisedAmount.value', $annualisedAmount)
                    ->whereContains('data.ytdMonthly.value', $ytdMonthly)
                    ->etc()
                )
            );
    })->with([
        'Weekly' => [
            Frequency::Weekly->value,
            Type::Gross->value,
            '2024',
            '2024-07-26',
            7692.32,
            'amountPerCycle' => '1923.08',
            'annualisedAmount' => '100000.16',
            'ytdMonthly' => '8333.35',
        ],
        'Fortnightly' => [
            Frequency::Fortnightly->value,
            Type::Gross->value,
            '2024',
            '2024-09-20',
            13846.14,
            'amountPerCycle' => '2307.69',
            'annualisedAmount' => '59999.94',
            'ytdMonthly' => '5000.00',
        ],
        'Monthly' => [
            Frequency::Monthly->value,
            Type::Gross->value,
            '2023',
            '2023-09-15',
            20000.01,
            'amountPerCycle' => '6666.67',
            'annualisedAmount' => '80000.04',
            'ytdMonthly' => '6666.67',
        ],
        'Current year and 31st' => [
            Frequency::Monthly->value,
            Type::Gross->value,
            '2024',
            '2024-03-31',
            45169,
            'amountPerCycle' => '5018.78',
            'annualisedAmount' => '60225.36',
            'ytdMonthly' => '5018.78',
        ],
        'Next financial year and 31st' => [
            Frequency::Monthly->value,
            Type::Gross->value,
            '2025',
            '2025-08-31',
            56000,
            'amountPerCycle' => '28000.00',
            'annualisedAmount' => '336000.00',
            'ytdMonthly' => '28000.00',
        ],
        'Next financial year and 30st' => [
            Frequency::Monthly->value,
            Type::Gross->value,
            '2025',
            '2025-09-30',
            56000,
            'amountPerCycle' => '18666.67',
            'annualisedAmount' => '224000.04',
            'ytdMonthly' => '18666.67',
        ],
        'Bi-Monthly' => [
            Frequency::BiMonthly->value,
            Type::Gross->value,
            '2024',
            '2024-09-30',
            37500.00,
            'amountPerCycle' => '6250.00',
            'annualisedAmount' => '150000.00',
            'ytdMonthly' => '12500.00',
        ],
    ]);

    it('returns YTD wage output with mid-year start', function (
        string $frequency,
        string $type,
        string $financialYearStart,
        string $paidTodate,
        float $income,
        string $midYearStartDate,
        string $amountPerCycle,
        string $annualisedAmount,
        string $ytdMonthly,
    ) {
        Date::setTestNow('2024-07-26');

        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.ytd-wage'), [
                'frequency' => $frequency,
                'type' => $type,
                'financial_year_start' => $financialYearStart,
                'paid_to_date' => $paidTodate,
                'income' => $income,
                'mid_year_start_date' => $midYearStartDate,
            ]
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->assertJson(fn (AssertableJson $json) => $json
                    ->whereContains('data.amountPerCycle.value', $amountPerCycle)
                    ->whereContains('data.annualisedAmount.value', $annualisedAmount)
                    ->whereContains('data.ytdMonthly.value', $ytdMonthly)
                    ->etc()
                )
            );
    })->with([
        'Weekly' => [
            Frequency::Weekly->value,
            Type::Gross->value,
            '2024',
            '2024-07-29',
            7692.32,
            '2024-07-01',
            'amountPerCycle' => '1923.08',
            'annualisedAmount' => '100000.16',
            'ytdMonthly' => '8333.35',
        ],
        'Fortnightly' => [
            Frequency::Fortnightly->value,
            Type::Gross->value,
            '2024',
            '2024-09-20',
            13846.14,
            '2024-07-02',
            'amountPerCycle' => '2307.69',
            'annualisedAmount' => '59999.94',
            'ytdMonthly' => '5000.00',
        ],
        'Monthly' => [
            Frequency::Monthly->value,
            Type::Gross->value,
            '2023',
            '2023-09-15',
            20000.01,
            '2023-08-01',
            'amountPerCycle' => '10000.01',
            'annualisedAmount' => '120000.12',
            'ytdMonthly' => '10000.01',
        ],
        'Bi-Monthly' => [
            Frequency::BiMonthly->value,
            Type::Gross->value,
            '2024',
            '2024-09-30',
            37500.00,
            '2024-08-01',
            'amountPerCycle' => '9375.00',
            'annualisedAmount' => '225000.00',
            'ytdMonthly' => '18750.00',
        ],
    ]);
});
