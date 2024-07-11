<?php

declare(strict_types=1);

use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Exceptions\InvalidFlatFee;
use Tests\TestCase;

uses(TestCase::class)
    ->group('ReferralHubs', 'ReferralHubFees');

describe(FlatFeeData::class, function () {
    it('requires maximum greater than minimum', function (float $maximum) {
        new FlatFeeData(
            Money::make(1000),
            Money::make($maximum),
            Money::make(100),
        );
    })->throws(InvalidFlatFee::class)->with([
        'Equal maximum' => [1000],
        'Less than minimum' => [999],
    ]);

    it('allows null maximum', function () {
        expect(new FlatFeeData(
            Money::make(1000),
            Money::make(100)
        ))
            ->minimumNaf->toEqual(Money::make(1000))
            ->maximumNaf->toBeNull()
            ->feePaid->toEqual(Money::make(100));
    });

    it('identifies a flat fee with no maximum', function () {
        expect(new FlatFeeData(
            Money::make(1000),
            Money::make(100)
        ))->hasUpperLimit()->toBeTrue();
    });

    it('identifies a flat fee with a maximum', function () {
        expect(new FlatFeeData(
            Money::make(1000),
            Money::make(100),
            Money::make(5000),
        ))->hasUpperLimit()->toBeFalse();
    });

    it('serialises to an array', function () {
        expect((new FlatFeeData(
            Money::make(1000),
            Money::make(100),
            Money::make(5000),
        ))->toArray())->toMatchArray([
            'minimumNaf' => [
                'value' => '1000.00',
                'currency' => '$1,000.00',
            ],
            'maximumNaf' => [
                'value' => '5000.00',
                'currency' => '$5,000.00',
            ],
            'feePaid' => [
                'value' => '100.00',
                'currency' => '$100.00',
            ],
        ]);
    });
});
