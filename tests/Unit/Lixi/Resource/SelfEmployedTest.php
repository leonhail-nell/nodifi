<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Testing\Assert;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('identifies current business income', function () {
    $employment = new SelfEmployed([
        'BusinessIncome' => [
            [
                'start_date' => '2016-07-06',
                'end_date' => null,
            ],
            [
                'start_date' => '2009-04-04',
                'end_date' => '2016-07-05',
            ],
        ],
    ]);

    tap($employment->currentIncome(), function (BusinessIncome $income) {
        expect($income->startDate->toDateString())->toBe('2016-07-06');
        expect($income->endDate)->toBeNull();
    });
});

it('identifies previous business income', function () {
    $employment = new SelfEmployed([
        'BusinessIncome' => [
            [
                'start_date' => '2016-07-06',
                'end_date' => null,
            ],
            [
                'start_date' => '2009-04-04',
                'end_date' => '2016-07-05',
            ],
        ],
    ]);

    tap($employment->previousIncome(), function (Collection $income) {
        expect($income)->not->toBeEmpty();
        expect($income->first())->toBeInstanceOf(BusinessIncome::class);
        expect($income->first()->startDate->toDateString())->toBe('2009-04-04');
        expect($income->first()->endDate->toDateString())->toBe('2016-07-05');
    });
});

it('sorts previous business income by start date', function () {
    Carbon::setTestNow('2022-05-25');

    $employment = new SelfEmployed([
        'BusinessIncome' => [
            [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
            [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
            [
                'start_date' => '2018-07-01',
                'end_date' => '2019-06-30',
            ],
            [
                'start_date' => '2019-07-01',
                'end_date' => '2020-06-30',
            ],
        ],
    ]);

    tap($employment->previousIncome(), function (Collection $income) {
        expect($income)->not->toBeEmpty();
        expect($income->where('start_date', '2021-07-01')->isEmpty())->toBeTrue();
        expect($income->map(fn (BusinessIncome $income) => [
            'start_date' => $income->startDate->toDateString(),
            'end_date' => $income->endDate->toDateString(),
        ])->values()->all())->toBe([
            [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
            [
                'start_date' => '2019-07-01',
                'end_date' => '2020-06-30',
            ],
            [
                'start_date' => '2018-07-01',
                'end_date' => '2019-06-30',
            ],
        ]);
    });
});

it('matches business income previous', function (string $field, string $status, string $start, string $end) {
    Carbon::setTestNow('2022-05-25');

    $employment = new SelfEmployed([
        '@Status' => $status,
        $field => [
            '@EndDate' => $end,
            '@ProfitBeforeTax' => 100000.00,
            '@StartDate' => $start,
        ],
    ]);

    tap($employment->income()->first(), function ($income) use ($start, $end) {
        expect($income['start_date'])->toBe($start);
        expect($income['end_date'])->toBe($end);
        expect($income['gross_annual_income'])->toBe(100000.00);
    });
})->with([
    'Business income year to date' => [
        'BusinessIncomeYearToDate',
        'Primary',
        '2021-07-01',
        '2022-05-25',
    ],
    'Business income recent' => [
        'BusinessIncomeRecent',
        'Previous',
        '2020-07-01',
        '2021-06-30',
    ],
    'Business income previous' => [
        'BusinessIncomePrevious',
        'Previous',
        '2019-07-01',
        '2020-06-30',
    ],
    'Business income prior' => [
        'BusinessIncomePrior',
        'Previous',
        '2018-07-01',
        '2019-06-30',
    ],
]);

it('falls back to correct business income', function () {
    $employment = new SelfEmployed([
        '@Status' => 'Previous',
        'BusinessIncome' => [
            [
                '@EndDate' => '2019-07-01',
                '@ProfitBeforeTax' => 100000.00,
                '@StartDate' => '2020-06-30',
            ],
            [
                '@EndDate' => '2020-07-01',
                '@ProfitBeforeTax' => 100000.00,
                '@StartDate' => '2021-06-30',
            ],
        ],
    ]);

    tap($employment->income()->first(), function ($income) {
        expect($income['end_date'])->toBe('2020-07-01');
        expect($income['start_date'])->toBe('2021-06-30');
        expect($income['gross_annual_income'])->toBe(100000.00);
    });
});

it('normalises business income', function () {
    Carbon::setTestNow('2022-05-25');

    $employment = new SelfEmployed([
        'BusinessIncomePrior' => [
            'start_date' => '2018-07-01',
            'end_date' => '2019-06-30',
        ],
        'BusinessIncomeRecent' => [
            'start_date' => '2020-07-01',
            'end_date' => '2021-06-30',
        ],
        'BusinessIncomeYearToDate' => [
            'start_date' => '2021-07-01',
            'end_date' => null,
        ],
        'BusinessIncomePrevious' => [
            'start_date' => '2019-07-01',
            'end_date' => '2020-06-30',
        ],
    ]);

    Assert::assertArraySubset([
        [
            'end_date' => null,
            'start_date' => '2021-07-01',
        ],
        [
            'end_date' => '2021-06-30',
            'start_date' => '2020-07-01',
        ],
        [
            'end_date' => '2020-06-30',
            'start_date' => '2019-07-01',
        ],
        [
            'end_date' => '2019-06-30',
            'start_date' => '2018-07-01',
        ],
    ], $employment->income()->values()->all());
});

it('dedupes business income', function () {
    $employment = new SelfEmployed([
        'BusinessIncome' => [
            [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
            [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
        ],
        'BusinessIncomeYearToDate' => [
            'start_date' => '2021-07-01',
            'end_date' => null,
        ],
        'BusinessIncomeRecent' => [
            'start_date' => '2020-07-01',
            'end_date' => '2021-06-30',
        ],
    ]);

    expect($employment->income())->toHaveCount(2);
    Assert::assertArraySubset([
        [
            'start_date' => '2021-07-01',
            'end_date' => null,
        ],
        [
            'start_date' => '2020-07-01',
            'end_date' => '2021-06-30',
        ],
    ], $employment->income()->values()->all());
});
