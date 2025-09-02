<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Models\Application\ReferralHubFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\ReferralHubs\Http\Requests\UpdateReferralHubAgreementRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(ReferralHub::class, function () {
    it('resolves referral fee data from a referral hub', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::ConsumerAsset)
            ->has(ReferralHubFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(1_000),
                        maximumNaf: Money::make(5_000),
                        feePaid: Money::make(250)
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        maximumNaf: Money::make(1_000),
                        feePaid: Money::make(100)
                    ),
                ],
            ])->consumerAsset()->flatFee(), 'fees')
            ->has(ReferralHubFee::factory([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 5.1,
                        maximum: Money::make(10_000)
                    ),
                ],
            ])->commercialAsset()->percentage(), 'fees')
            ->create([
                'loan_types' => [
                    ReferralHubLoanType::ConsumerAsset,
                    ReferralHubLoanType::CommercialAsset,
                ],
            ]);

        expect($data = ReferralFeeData::fromReferralHub($hub))->toHaveCount(2);

        expect($data[0])
            ->description->toBe('$100 to $250')
            ->fees->toHaveCount(2);

        expect($data[1])
            ->description->toBe('5.1% up to $10,000')
            ->fees->toHaveCount(1);
    });
});

describe(ReferralHubAgreement::class, function () {
    it('resolves referral fee data from a referral hub agreement', function () {
        $agreement = ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory()->consumerAsset()->flatFee(), 'fees')
            ->has(ReferralHubAgreementFee::factory()->commercialAsset()->percentage(), 'fees')
            ->create([
                'referral_hub_id' => ReferralHub::factory()->open()->withReferralAgreementExecutor()->create([
                    'loan_types' => [
                        ReferralHubLoanType::ConsumerAsset,
                        ReferralHubLoanType::CommercialAsset,
                    ],
                ])->id,
            ]);

        expect($data = ReferralFeeData::fromReferralHubAgreement($agreement))
            ->toHaveCount(2);

        expect($data[0])
            ->description->toBe('$100 to $500')
            ->fees->toHaveCount(3);

        expect($data[1])
            ->description->toBe('10.0% up to $10,000')
            ->fees->toHaveCount(1);
    });

    it('resolves referral fee data from update referral hub agreement request', function () {
        $request = new UpdateReferralHubAgreementRequest(
            [
                'rates' => [
                    [
                        'loanType' => 'Personal Loan',
                        'feeType' => 'flat-fee',
                        'fees' => [
                            [
                                'minimumNaf' => 900,
                                'maximumNaf' => 4000,
                                'feePaid' => 200,
                            ],
                        ],
                    ],
                    [
                        'loanType' => 'Business Funding',
                        'feeType' => 'percentage',
                        'fees' => [
                            [
                                'amount' => 100,
                                'maximum' => 300,
                            ],
                        ],
                    ],
                ]]);

        expect($data = ReferralFeeData::fromUpdateReferralHubAgreementRequest($request))
            ->toHaveCount(2);

        expect($data[0]->fees->first())
            ->minimumNaf->toFloat()->toBe(900.0)
            ->feePaid->toFloat()->toBe(200.0)
            ->maximumNaf->toFloat()->toBe(4000.0);

        expect($data[1]->fees->first())
            ->amount->toBe(100.0)
            ->maximum->toFloat()->toBe(300.0);
    });
});

describe(ReferralHubFee::class, function () {
    it('correctly formats the description with no fees', function () {
        $fee = ReferralHubFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => null,
                'percentage_fees' => null,
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });

    it('correctly formats the description with empty set of flat fees', function () {
        $fee = ReferralHubFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => [],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });

    it('correctly formats the description with empty set of percentage fees', function () {
        $fee = ReferralHubFee::factory()
            ->consumerAsset()
            ->percentage()
            ->create([
                'percentage_fees' => [],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });

    it('correctly formats flat fee description with one tier', function () {
        $fee = ReferralHubFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        feePaid: Money::make(100),
                    ),
                ],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('$100');
    });

    it('correctly formats flat fee description with multiple tiers', function () {
        $fee = ReferralHubFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        feePaid: Money::make(1_000),
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        feePaid: Money::make(100),
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        feePaid: Money::make(500),
                    ),
                ],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('$100 to $1,000');
    });

    it('correctly formats flat fee description with no tiers', function () {
        $fee = ReferralHubFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => null,
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });

    it('correctly formats percentage description without upper limit', function () {
        $fee = ReferralHubFee::factory()
            ->consumerAsset()
            ->percentage()
            ->create([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 5,
                    ),
                ],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('5.0%');
    });

    it('correctly formats percentage description with upper limit', function () {
        $fee = ReferralHubFee::factory()
            ->consumerAsset()
            ->percentage()
            ->create([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 5.2,
                        maximum: Money::make(10_000),
                    ),
                ],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('5.2% up to $10,000');
    });

    it('correctly formats percentage description with no value', function () {
        $fee = ReferralHubFee::factory()
            ->consumerAsset()
            ->percentage()
            ->create([
                'percentage_fees' => null,
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });
});

describe(ReferralHubAgreementFee::class, function () {
    it('correctly formats the description with no fees', function () {
        $fee = ReferralHubAgreementFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => null,
                'percentage_fees' => null,
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });

    it('correctly formats the description with empty set of flat fees', function () {
        $fee = ReferralHubAgreementFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => [],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });

    it('correctly formats the description with empty set of percentage fees', function () {
        $fee = ReferralHubAgreementFee::factory()
            ->consumerAsset()
            ->percentage()
            ->create([
                'percentage_fees' => [],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });

    it('correctly formats flat fee description with one tier', function () {
        $fee = ReferralHubAgreementFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        feePaid: Money::make(100),
                    ),
                ],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('$100');
    });

    it('correctly formats flat fee description with multiple tiers', function () {
        $fee = ReferralHubAgreementFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        feePaid: Money::make(1_000),
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        feePaid: Money::make(100),
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        feePaid: Money::make(500),
                    ),
                ],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('$100 to $1,000');
    });

    it('correctly formats flat fee description with no tiers', function () {
        $fee = ReferralHubAgreementFee::factory()
            ->consumerAsset()
            ->flatFee()
            ->create([
                'flat_fees' => null,
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });

    it('correctly formats percentage description without upper limit', function () {
        $fee = ReferralHubAgreementFee::factory()
            ->consumerAsset()
            ->percentage()
            ->create([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 5,
                    ),
                ],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('5.0%');
    });

    it('correctly formats percentage description with upper limit', function () {
        $fee = ReferralHubAgreementFee::factory()
            ->consumerAsset()
            ->percentage()
            ->create([
                'percentage_fees' => [
                    new PercentageFeeData(
                        amount: 5.2,
                        maximum: Money::make(10_000),
                    ),
                ],
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('5.2% up to $10,000');
    });

    it('correctly formats percentage description with no value', function () {
        $fee = ReferralHubAgreementFee::factory()
            ->consumerAsset()
            ->percentage()
            ->create([
                'percentage_fees' => null,
            ]);

        expect(ReferralFeeData::fromFee($fee))
            ->description->toBe('');
    });

    it('returns the correct additional fees for the loan type regardless of fee type', function (ReferralHubFee|ReferralHubAgreementFee $fee, int $expectedCount) {
        expect(ReferralFeeData::fromFee($fee))
            ->additionalFees->toHaveCount($expectedCount);
    })->with([
        'Referral Hub Fee processing loan type' => [
            fn () => ReferralHubFee::factory()
                ->commercialAssetCopilotProcessing()
                ->flatFee()
                ->create(),
            3,
        ],
        'Referral Hub Agreement Fee processing loan type' => [
            fn () => ReferralHubAgreementFee::factory()
                ->coPilotProcessing()
                ->flatFee()
                ->create(),
            3,
        ],
        'Referral Hub Fee with standard loan type' => [
            fn () => ReferralHubFee::factory()
                ->commercialAssetCopilot()
                ->flatFee()
                ->create(),
            0,
        ],
        'Referral Hub Agreement Fee with standard loan type' => [
            fn () => ReferralHubAgreementFee::factory()
                ->coPilot()
                ->flatFee()
                ->create(),
            0,
        ],
    ]);
});
