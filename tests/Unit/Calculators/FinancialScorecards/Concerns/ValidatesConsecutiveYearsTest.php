<?php

declare(strict_types=1);

use App\Calculators\FinancialScorecards\Concerns\ValidatesConsecutiveYears;
use Tests\TestCase;

uses(TestCase::class, ValidatesConsecutiveYears::class);

describe(ValidatesConsecutiveYears::class, function () {
    it('returns true when items contain the required consecutive years', function (array $years, int $required, bool $expected) {
        $items = collect($years)->map(fn ($year) => ['year' => (string) $year]);

        expect(static::hasMinimumConsecutiveYears($items, $required))->toBe($expected);
    })->with([
        '2 consecutive from 2 sequential' => [
            'years' => [2023, 2024],
            'required' => 2,
            'expected' => true,
        ],
        '2 consecutive from 3 sequential' => [
            'years' => [2022, 2023, 2024],
            'required' => 2,
            'expected' => true,
        ],
        '3 consecutive from 3 sequential' => [
            'years' => [2022, 2023, 2024],
            'required' => 3,
            'expected' => true,
        ],
        '2 consecutive from non-sequential with a gap' => [
            'years' => [2020, 2023, 2024],
            'required' => 2,
            'expected' => true,
        ],
        '3 consecutive required but only 2 sequential' => [
            'years' => [2020, 2023, 2024],
            'required' => 3,
            'expected' => false,
        ],
        'no consecutive years' => [
            'years' => [2020, 2022, 2024],
            'required' => 2,
            'expected' => false,
        ],
        'single year' => [
            'years' => [2024],
            'required' => 2,
            'expected' => false,
        ],
        'empty collection' => [
            'years' => [],
            'required' => 2,
            'expected' => false,
        ],
        'unsorted years still detected' => [
            'years' => [2024, 2022, 2023],
            'required' => 3,
            'expected' => true,
        ],
        'duplicate years are handled' => [
            'years' => [2023, 2023, 2024],
            'required' => 2,
            'expected' => true,
        ],
        '4 consecutive from 4 sequential' => [
            'years' => [2021, 2022, 2023, 2024],
            'required' => 4,
            'expected' => true,
        ],
    ]);

    it('supports a custom year key', function () {
        $items = collect([
            ['financial_year' => '2023'],
            ['financial_year' => '2024'],
        ]);

        expect(static::hasMinimumConsecutiveYears($items, 2, 'financial_year'))->toBeTrue();
    });
});
