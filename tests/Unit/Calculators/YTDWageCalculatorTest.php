<?php

declare(strict_types=1);

use App\Calculators\YearToDateWages\Controllers\CalculateYearToDateWageController;
use App\Calculators\YearToDateWages\Enums\Frequency;
use App\Calculators\YearToDateWages\Enums\Type;
use App\Calculators\YearToDateWages\Requests\YTDWageCalculatorRequest;
use App\Calculators\YearToDateWages\Responses\YTDWageCalculatorResponse;
use Illuminate\Http\Request;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

/**
 * @group Calculators
 */
beforeEach(function () {
    $this->travelTo('2023-06-01');
});

it('calculates the wage correctly', function () {
    expect(calculate()->toResponse(request())->getData(assoc: true)['data'])->toEqual([
        'amountPerCycle' => [
            'value' => '2777.78',
            'currency' => '$2,777.78',
        ],
        'annualisedAmount' => [
            'value' => '144444.56',
            'currency' => '$144,444.56',
        ],
        'ytdMonthly' => [
            'value' => '12037.05',
            'currency' => '$12,037.05',
        ],
    ]);
});

it('calculates the wage in all cycles', function (
    Frequency $frequency,
    string $amountPerCycle,
    string $annualisedAmount,
    string $ytdMonthly,
) {
    expect(calculate([
        'financial_year_start' => '2027',
        'paid_to_date' => '2028-08-13',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 70000,
    ])->toResponse(request())->getData()->data)
        ->amountPerCycle->value->toBe($amountPerCycle)
        ->annualisedAmount->value->toBe($annualisedAmount)
        ->ytdMonthly->value->toBe($ytdMonthly);
})->with('frequencyProviderWithResults');

it('calculates the wage in all cycles for mid year start date', function (
    Frequency $frequency,
    string $amountPerCycle,
    string $annualisedAmount,
    string $ytdMonthly,
) {
    expect(calculate([
        'financial_year_start' => '2027',
        'paid_to_date' => '2028-11-13',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 5000,
        'mid_year_start_date' => '2028-08-01',
    ])->toResponse(request())->getData()->data)
        ->amountPerCycle->value->toBe($amountPerCycle)
        ->annualisedAmount->value->toBe($annualisedAmount)
        ->ytdMonthly->value->toBe($ytdMonthly);
})->with('frequencyProviderWithResultsForMidYearStartDate');

it('calculates ytd monthly with zero days to date', function (Frequency $frequency, string $expected) {
    expect(calculate([
        'financial_year_start' => '2023',
        'paid_to_date' => '2023-06-30',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 5000,
    ])->toResponse(request())->getData())
        ->data->ytdMonthly->value->toBe($expected);
})->with('zeroDaysProvider');

it('calculates wage with no income', function (Frequency $frequency) {
    expect(calculate([
        'financial_year_start' => '2023',
        'paid_to_date' => '2023-06-30',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 0,
    ])->toResponse(request())->getData())
        ->data->ytdMonthly->value->toBe('0.00');
})->with('frequencyProviderWithResults');

it('calculates wage with max financial year', function (Frequency $frequency, string $expected) {
    expect(calculate([
        'financial_year_start' => '2030',
        'paid_to_date' => '2030-10-16',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 100000,
    ])->toResponse(request())->getData())
        ->data->ytdMonthly->value->toBe($expected);
})->with('maxYearProvider');

it('calculates wage with max financial year for mid year start date', function (Frequency $frequency, string $expected) {
    expect(calculate([
        'financial_year_start' => '2030',
        'paid_to_date' => '2030-10-16',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 100000,
        'mid_year_start_date' => '2030-08-01',
    ])->toResponse(request())->getData())
        ->data->ytdMonthly->value->toBe($expected);
})->with('maxYearProviderForMidYearStartDate');

it('calculates ytd amount with one days to date', function () {
    $result = calculate([
        'financial_year_start' => '2030',
        'paid_to_date' => '2030-07-01',
        'frequency' => Frequency::Monthly->value,
        'type' => Type::Gross->value,
        'income' => 55000.00,
    ]);

    expect($result->toResponse(request())->getData(assoc: true)['data'])->toBe([
        'amountPerCycle' => [
            'value' => '55000.00',
            'currency' => '$55,000.00',
        ],
        'annualisedAmount' => [
            'value' => '660000.00',
            'currency' => '$660,000.00',
        ],
        'ytdMonthly' => [
            'value' => '55000.00',
            'currency' => '$55,000.00',
        ],
    ]);
});

function calculate(array $request = []): YTDWageCalculatorResponse
{
    app()->bind('request', fn () => Request::create('/', 'POST', $request ?: [
        'financial_year_start' => '2023',
        'paid_to_date' => '2023-11-01',
        'frequency' => Frequency::Weekly->value,
        'type' => Type::Gross->value,
        'income' => 50000,
    ])->setUserResolver(fn () => test()->resolveActor('admin')));

    return app()->get(CalculateYearToDateWageController::class)->__invoke(
        app()->get(YTDWageCalculatorRequest::class)
    );
}

dataset('maxYearProvider', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '27083.33',
    ];

    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '27083.33',
    ];

    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
        '25000.00',
    ];

    yield 'Monthly' => [
        Frequency::Monthly,
        '25000.00',
    ];
});

dataset('maxYearProviderForMidYearStartDate', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '39393.94',
    ];

    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '36111.12',
    ];

    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
        '33333.34',
    ];

    yield 'Monthly' => [
        Frequency::Monthly,
        '33333.33',
    ];
});

dataset('zeroDaysProvider', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '21666.67',
    ];

    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '10833.33',
    ];

    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
        '416.66',
    ];

    yield 'Monthly' => [
        Frequency::Monthly,
        '416.67',
    ];
});

dataset('frequencyProviderWithResults', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '1186.44',
        '61694.88',
        '5141.24',
    ];

    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '2333.33',
        '60666.58',
        '5055.55',
    ];

    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
        '23333.33',
        '559999.92',
        '46666.66',
    ];

    yield 'Monthly' => [
        Frequency::Monthly,
        '35000.00',
        '420000.00',
        '35000.00',
    ];
});

dataset('frequencyProviderWithResultsForMidYearStartDate', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '333.33',
        '17333.16',
        '1444.43',
    ];

    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '625.00',
        '16250.00',
        '1354.17',
    ];

    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
        '714.29',
        '17142.96',
        '1428.58',
    ];

    yield 'Monthly' => [
        Frequency::Monthly,
        '1250.00',
        '15000.00',
        '1250.00',
    ];
});
