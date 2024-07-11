<?php

declare(strict_types=1);

use App\Models\Application\ReferralHubAgreementFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ReferralHubs', 'ReferralHubFees');

/**
 * These tests, by and large, duplicate those for ReferralHubFees, because the
 * behaviour is also largely the same. They're a mapping between default of
 * the referral hub and those that are attached to a specific agreement.
 */
describe(ReferralHubAgreementFee::class, function () {
    it('serialises flat fees', function () {
        ReferralHubAgreementFee::factory()->businessFunding()->flatFee()->create([
            'flat_fees' => [
                new FlatFeeData(
                    minimumNaf: Money::make(1000),
                    maximumNaf: Money::make(5000),
                    feePaid: Money::make(100)
                ),
            ],
        ]);

        expect(ReferralHubAgreementFee::first())
            ->getRawOriginal('flat_fees')->toBeJson()
            ->flat_fees->toContainOnlyInstancesOf(FlatFeeData::class)
            ->fees->toContainOnlyInstancesOf(FlatFeeData::class);
    });

    it('serialises upfront percentages', function () {
        ReferralHubAgreementFee::factory()->personalLoan()->percentage()->create([
            'percentage_fees' => [
                new PercentageFeeData(
                    amount: 10,
                    maximum: Money::make(25_000),
                ),
            ],
        ]);

        expect(ReferralHubAgreementFee::first())
            ->getRawOriginal('percentage_fees')->toBeJson()
            ->percentage_fees->toContainOnlyInstancesOf(PercentageFeeData::class)
            ->fees->toContainOnlyInstancesOf(PercentageFeeData::class);
    });

    it('handles no flat fees', function () {
        ReferralHubAgreementFee::factory()->businessFunding()->flatFee()->create([
            'flat_fees' => null,
        ]);

        expect(ReferralHubAgreementFee::first())
            ->flat_fees->toBeNull()
            ->fees->toBeNull();
    });

    it('handles no percentage fees', function () {
        ReferralHubAgreementFee::factory()->personalLoan()->percentage()->create([
            'percentage_fees' => null,
        ]);

        expect(ReferralHubAgreementFee::first())
            ->percentage_fees->toBeNull()
            ->fees->toBeNull();
    });
});
