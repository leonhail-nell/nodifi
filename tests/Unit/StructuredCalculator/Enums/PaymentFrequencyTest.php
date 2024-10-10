<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use Carbon\CarbonInterval;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

describe(PaymentFrequency::class, function () {
    it('can identify the payment frequency unit in terms of time period', function (
        PaymentFrequency $frequency,
        ?int $periods,
        string $unit,
    ) {
        expect($frequency->unit($periods))->toBe($unit);
    })->with([
        'Weeks - null' => [PaymentFrequency::Weekly, null, '1 weeks'],
        'Weeks - 1' => [PaymentFrequency::Weekly, 1, '1 weeks'],
        'Weeks - 3' => [PaymentFrequency::Weekly, 3, '3 weeks'],
        'Fortnightly - null' => [PaymentFrequency::Fortnightly, null, '2 weeks'],
        'Fortnightly - 1' => [PaymentFrequency::Fortnightly, 1, '2 weeks'],
        'Fortnightly - 3' => [PaymentFrequency::Fortnightly, 3, '6 weeks'],
        'Monthly - null' => [PaymentFrequency::Monthly, null, '1 months'],
        'Monthly - 1' => [PaymentFrequency::Monthly, 1, '1 months'],
        'Monthly - 3' => [PaymentFrequency::Monthly, 3, '3 months'],
        'Quarterly - null' => [PaymentFrequency::Quarterly, null, '1 quarters'],
        'Quarterly - 1' => [PaymentFrequency::Quarterly, 1, '1 quarters'],
        'Quarterly - 3' => [PaymentFrequency::Quarterly, 3, '3 quarters'],
        'Half-Yearly - null' => [PaymentFrequency::HalfYearly, null, '6 months'],
        'Half-Yearly - 1' => [PaymentFrequency::HalfYearly, 1, '6 months'],
        'Half-Yearly - 3' => [PaymentFrequency::HalfYearly, 3, '18 months'],
        'Annually - null' => [PaymentFrequency::Annual, null, '1 years'],
        'Annually - 1' => [PaymentFrequency::Annual, 1, '1 years'],
        'Annually - 3' => [PaymentFrequency::Annual, 3, '3 years'],
        'Structured - null' => [PaymentFrequency::Structured, null, '1 months'],
        'Structured - 1' => [PaymentFrequency::Structured, 1, '1 months'],
        'Structured - 3' => [PaymentFrequency::Structured, 3, '3 months'],
    ]);

    it('resolves interval for a given frequency', function (PaymentFrequency $frequency, CarbonInterval $interval) {
        test()->travelTo('2024-07-31 00:00:00');

        expect($frequency->interval())->toEqual($interval);
    })->with([
        'Weekly' => [PaymentFrequency::Weekly, CarbonInterval::week()],
        'Fortnightly' => [PaymentFrequency::Fortnightly, CarbonInterval::weeks(2)],
        'Monthly' => [PaymentFrequency::Monthly, CarbonInterval::month(1)],
        'Quarterly' => [PaymentFrequency::Quarterly, CarbonInterval::months(3)],
        'Half-Yearly' => [PaymentFrequency::HalfYearly, CarbonInterval::months(6)],
        'Annual' => [PaymentFrequency::Annual, CarbonInterval::year()],
        'Structured' => [PaymentFrequency::Structured, CarbonInterval::month(1)],
    ]);
});
