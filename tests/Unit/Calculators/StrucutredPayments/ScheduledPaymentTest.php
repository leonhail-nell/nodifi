<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Data\Input\ScheduledPayment;
use Tests\TestCase;

uses(TestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(ScheduledPayment::class, function () {
    it('handles date format correctly', function (string $date, string $expected) {
        expect(ScheduledPayment::fromArray([
            'period' => 1,
            'date' => $date,
            'paymentAmount' => '10,000.00',
        ]))->date->toDateString()->toBe($expected);
    })->with([
        'd/m/Y' => ['13/08/2024', '2024-08-13'],
        'd-m-Y' => ['13-08-2024', '2024-08-13'],
    ]);
});
