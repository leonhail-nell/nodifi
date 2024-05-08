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
    expect(calculate()->toResponse(request())->getData(assoc: true))->toMatchSnapshot();
});

it('calculates the wage in all cycles', function (Frequency $frequency) {
    $result = calculate([
        'financial_year_start' => '2027',
        'paid_to_date' => '2028-08-13',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 70000,
    ]);

    expect($result->toResponse(request())->getData(assoc: true))->toMatchSnapshot();
})->with('frequencyProvider');

it('calculates ytd monthly with zero days to date', function (Frequency $frequency, string $expected) {
    $result = calculate([
        'financial_year_start' => '2023',
        'paid_to_date' => '2023-06-30',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 5000,
    ]);

    expect($result->toResponse(request())->getData(assoc: true)['data']['ytdMonthly']['value'])->toEqual($expected);
})->with('zeroDaysProvider');

it('calculates wage with no income', function (Frequency $frequency) {
    $result = calculate([
        'financial_year_start' => '2023',
        'paid_to_date' => '2023-06-30',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 0,
    ]);

    expect($result->toResponse(request())->getData(assoc: true)['data']['ytdMonthly']['value'])->toEqual('0.00');
})->with('frequencyProvider');

it('calculates wage with max financial year', function (Frequency $frequency, string $expected) {
    $result = calculate([
        'financial_year_start' => '2030',
        'paid_to_date' => '2030-10-16',
        'frequency' => $frequency->value,
        'type' => Type::Gross->value,
        'income' => 100000,
    ]);

    expect($result->toResponse(request())->getData(assoc: true)['data']['ytdMonthly']['value'])->toEqual($expected);
})->with('maxYearProvider');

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

dataset('zeroDaysProvider', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
        '0.00',
    ];
    yield 'Fortnightly' => [
        Frequency::Fortnightly,
        '0.00',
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

dataset('frequencyProvider', function () {
    yield 'Weekly' => [
        Frequency::Weekly,
    ];
    yield 'Fortnightly' => [
        Frequency::Fortnightly,
    ];
    yield 'Bi-Monthly' => [
        Frequency::BiMonthly,
    ];
    yield 'Monthly' => [
        Frequency::Monthly,
    ];
});
