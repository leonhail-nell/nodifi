<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(AdditionalPayment::class, function () {
    it('handles date format correctly', function (string $date, string $expected) {
        expect(AdditionalPayment::fromArray([
            'period' => 1,
            'date' => $date,
            'amount' => 10_000,
        ]))->date->toDateString()->toBe($expected);
    })->with([
        'd/m/Y' => ['13/08/2024', '2024-08-13'],
        'd-m-Y' => ['13-08-2024', '2024-08-13'],
    ]);
});
