<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\NormalisePaymentTerm;
use Tests\TestCase;

uses(TestCase::class);

it('converts an amount of months to a term', function () {
    expect(NormalisePaymentTerm::fromMonths(Frequency::fortnightly(), 9))
        ->numberOfMonths()->toBe(9.0)
        ->numberOfPayments()->toBe(19.5);
});

it('converts a loan term to an amount of months', function () {
    expect(NormalisePaymentTerm::fromPayments(Frequency::fortnightly(), 10))
        ->numberOfPayments()->toBe(10.0)
        ->numberOfMonths()->toBe(4.6);
});

it('converts from months to term without losing precision', function () {
    $fortnights = 10;

    $asMonths = NormalisePaymentTerm::fromPayments(Frequency::fortnightly(), $fortnights)->numberOfMonths();

    $backToFortnights = NormalisePaymentTerm::fromMonths(Frequency::fortnightly(), $asMonths)->numberOfPayments();

    $andMonthsAgain = NormalisePaymentTerm::fromPayments(Frequency::fortnightly(), $backToFortnights)->numberOfMonths();

    expect($asMonths)->toBe(4.6);
    expect($backToFortnights)->toBe(10.0);
    expect($andMonthsAgain)->toBe(4.6);
});

it('handles a term of zero', function () {
    expect(NormalisePaymentTerm::fromPayments(Frequency::fortnightly(), 0))
        ->numberOfPayments()->toBe(0.0)
        ->numberOfMonths()->toBe(0.0);

    expect(NormalisePaymentTerm::fromMonths(Frequency::fortnightly(), 0))
        ->numberOfMonths()->toBe(0.0)
        ->numberOfPayments()->toBe(0.0);
});

it('converts payment terms to amoount of months inclusive of partial months', function () {
    expect(NormalisePaymentTerm::fromPayments(Frequency::fortnightly(), 10))
        ->numberOfPayments()->toBe(10.0)
        ->numberOfMonthsInclusive()->toBe(5);
});

it('ensures inclusive months is the same as partial months when the frequency is monthly', function () {
    expect(NormalisePaymentTerm::fromPayments(Frequency::monthly(), 11))
        ->numberOfPayments()->toBe(11.0)
        ->numberOfMonths()->toBe(11.0)
        ->numberOfMonthsInclusive()->toBe(11);

    expect(NormalisePaymentTerm::fromMonths(Frequency::fortnightly(), 10))
        ->numberOfMonths()->toBe(10.0)
        ->numberOfMonthsInclusive()->toBe(10);
});
