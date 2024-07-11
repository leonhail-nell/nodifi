<?php

declare(strict_types=1);

use App\Models\Application\ReferralHubFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ReferralHubs', 'ReferralHubFees');

describe(ReferralHubFee::class, function () {
    it('serialises flat fees', function () {
        ReferralHubFee::factory()->businessFunding()->flatFee()->create([
            'flat_fees' => [
                new FlatFeeData(
                    minimumNaf: Money::make(1000),
                    maximumNaf: Money::make(5000),
                    feePaid: Money::make(100)
                ),
            ],
        ]);

        expect(ReferralHubFee::first())
            ->getRawOriginal('flat_fees')->toBeJson()
            ->flat_fees->toContainOnlyInstancesOf(FlatFeeData::class)
            ->fees->toContainOnlyInstancesOf(FlatFeeData::class);
    });

    it('serialises upfront percentages', function () {
        ReferralHubFee::factory()->personalLoan()->percentage()->create([
            'percentage_fees' => [
                new PercentageFeeData(
                    amount: 10,
                    maximum: Money::make(25_000),
                ),
            ],
        ]);

        expect(ReferralHubFee::first())
            ->getRawOriginal('percentage_fees')->toBeJson()
            ->percentage_fees->toContainOnlyInstancesOf(PercentageFeeData::class)
            ->fees->toContainOnlyInstancesOf(PercentageFeeData::class);
    });

    it('handles no flat fees', function () {
        ReferralHubFee::factory()->businessFunding()->flatFee()->create([
            'flat_fees' => null,
        ]);

        expect(ReferralHubFee::first())
            ->flat_fees->toBeNull()
            ->fees->toBeNull();
    });

    it('handles no percentage fees', function () {
        ReferralHubFee::factory()->personalLoan()->percentage()->create([
            'percentage_fees' => null,
        ]);

        expect(ReferralHubFee::first())
            ->percentage_fees->toBeNull()
            ->fees->toBeNull();
    });
});
