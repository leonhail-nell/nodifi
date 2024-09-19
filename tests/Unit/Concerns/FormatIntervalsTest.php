<?php

declare(strict_types=1);

use App\Concerns\FormatsIntervals;
use Carbon\CarbonInterval;
use Tests\TestCase;

uses(TestCase::class, FormatsIntervals::class);

describe(FormatsIntervals::class, function () {
    it('formats the duration to a years and months string', function (?CarbonInterval $duration, ?string $expected) {
        expect($this->toYearsMonths($duration))->toBe($expected);
    })->with([
        'Duration with years' => [
            'duration' => fn () => CarbonInterval::years(22),
            'expected' => '22 years',
        ],
        'Duration with years and months' => [
            'duration' => fn () => CarbonInterval::create(2, 10),
            'expected' => '2 years, 10 months',
        ],
        'Duration with just months' => [
            'duration' => fn () => CarbonInterval::months(10),
            'expected' => '10 months',
        ],
        'Duration with just one month' => [
            'duration' => fn () => CarbonInterval::months(1),
            'expected' => '1 month',
        ],
        'Duration with weeks' => [
            'duration' => fn () => CarbonInterval::create(1, 2, 3),
            'expected' => '1 year, 3 months',
        ],
        'Zero duration' => [
            'duration' => fn () => CarbonInterval::years(0),
            'expected' => '0 months',
        ],
        'Null duration' => [
            'duration' => fn () => null,
            'expected' => '0 months',
        ],
    ]);
});
