<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Actions\UpdateReferralFee;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(UpdateReferralFee::class, function () {
    beforeEach(function () {
        $this->referralHub = ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::ConsumerAsset)
            ->has(ReferralHubFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(1_000),
                        maximumNaf: Money::make(5_000),
                        feePaid: Money::make(250)
                    ),
                ],
            ])->consumerAsset()->flatFee(), 'fees')
            ->create();

        $this->user = User::factory()
            ->groupAppManager()->active()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $this->referralHub->group_id,
            ]);
    });

    it('will not authorize a non-principal user', function () {
        expect(app(UpdateReferralFee::class)
            ->__invoke(
                referralHub: ReferralHub::factory()->create(),
                user: User::factory()->create(),
                referralFees: ReferralFeeData::collection(
                    [
                        new ReferralFeeData(
                            loanType: ReferralHubLoanType::ConsumerAsset,
                            feeType: ReferralHubFeeType::FlatFee,
                            description: '',
                            fees: collect([
                                new FlatFeeData(
                                    minimumNaf: Money::make(900),
                                    maximumNaf: Money::make(4000),
                                    feePaid: Money::make(200)
                                ),
                            ])
                        ),
                    ])));
    })->throws(AuthorizationException::class);

    it('can update existing referral fee', function () {
        expect(app(UpdateReferralFee::class)
            ->__invoke(
                referralHub: $this->referralHub,
                user: $this->user,
                referralFees: ReferralFeeData::collection(
                    [
                        new ReferralFeeData(
                            loanType: ReferralHubLoanType::ConsumerAsset,
                            feeType: ReferralHubFeeType::FlatFee,
                            description: '',
                            fees: collect([
                                new FlatFeeData(
                                    minimumNaf: Money::make(900),
                                    maximumNaf: Money::make(4000),
                                    feePaid: Money::make(200)
                                ),
                            ])
                        ),
                    ]
                ))
        )->toBeInstanceOf(ReferralHub::class);

        expect($data = ReferralFeeData::fromReferralHub($this->referralHub))->toHaveCount(1)
            ->and($data[0])
            ->loanType->toBe(ReferralHubLoanType::ConsumerAsset)
            ->feeType->toBe(ReferralHubFeeType::FlatFee)
            ->and($data[0]->fees[0])
            ->minimumNaf->toFloat()->toBe(900.0)
            ->feePaid->toFloat()->toBe(200.0)
            ->maximumNaf->toFloat()->toBe(4000.0);
    });

    it('can add a new referral fee record', function () {
        expect(app(UpdateReferralFee::class)
            ->__invoke(
                referralHub: $this->referralHub,
                user: $this->user,
                referralFees: ReferralFeeData::collection(
                    [
                        new ReferralFeeData(
                            loanType: ReferralHubLoanType::PersonalLoan,
                            feeType: ReferralHubFeeType::FlatFee,
                            description: '',
                            fees: collect([
                                new FlatFeeData(
                                    minimumNaf: Money::make(500),
                                    maximumNaf: Money::make(2000),
                                    feePaid: Money::make(100)
                                ),
                                new FlatFeeData(
                                    minimumNaf: Money::make(200),
                                    maximumNaf: Money::make(1000),
                                    feePaid: Money::make(50)
                                ),
                            ])
                        ),
                    ]
                ))
        )->toBeInstanceOf(ReferralHub::class);

        expect($data = ReferralFeeData::fromReferralHub($this->referralHub))->toHaveCount(2)
            ->and($data[1])
            ->loanType->toBe(ReferralHubLoanType::PersonalLoan)
            ->feeType->toBe(ReferralHubFeeType::FlatFee)
            ->and($data[1]->fees[0])
            ->minimumNaf->toFloat()->toBe(500.0)
            ->feePaid->toFloat()->toBe(100.0)
            ->maximumNaf->toFloat()->toBe(2000.0)
            ->and($data[1]->fees[1])
            ->minimumNaf->toFloat()->toBe(200.0)
            ->feePaid->toFloat()->toBe(50.0)
            ->maximumNaf->toFloat()->toBe(1000.0);
    });

    it('can add percentage fees', function () {
        expect(app(UpdateReferralFee::class)
            ->__invoke(
                referralHub: $this->referralHub,
                user: $this->user,
                referralFees: ReferralFeeData::collection(
                    [
                        new ReferralFeeData(
                            loanType: ReferralHubLoanType::PersonalLoan,
                            feeType: ReferralHubFeeType::Percentage,
                            description: '',
                            fees: collect([
                                new PercentageFeeData(
                                    amount: 200.5,
                                    maximum: Money::make(2000),
                                ),
                            ])
                        ),
                    ]
                ))
        )->toBeInstanceOf(ReferralHub::class);

        expect($data = ReferralFeeData::fromReferralHub($this->referralHub))->toHaveCount(2)
            ->and($data[1])
            ->loanType->toBe(ReferralHubLoanType::PersonalLoan)
            ->feeType->toBe(ReferralHubFeeType::Percentage)
            ->and($data[1]->fees[0])
            ->amount->toBe(200.5)
            ->maximum->toFloat()->toBe(2000.0);
    });

    it('does not create a new fee structure when switching fee type for same loan type', function () {
        $this->referralHub->fees()->delete();

        app(UpdateReferralFee::class)
            ->__invoke(
                referralHub: $this->referralHub,
                user: $this->user,
                referralFees: ReferralFeeData::collection(
                    [
                        new ReferralFeeData(
                            loanType: ReferralHubLoanType::PersonalLoan,
                            feeType: ReferralHubFeeType::FlatFee,
                            description: '',
                            fees: collect([
                                new FlatFeeData(
                                    minimumNaf: Money::make(500),
                                    maximumNaf: Money::make(2000),
                                    feePaid: Money::make(100)
                                ),
                                new FlatFeeData(
                                    minimumNaf: Money::make(200),
                                    maximumNaf: Money::make(1000),
                                    feePaid: Money::make(50)
                                ),
                            ])
                        ),
                    ]
                ));

        app(UpdateReferralFee::class)
            ->__invoke(
                referralHub: $this->referralHub,
                user: $this->user,
                referralFees: ReferralFeeData::collection(
                    [
                        new ReferralFeeData(
                            loanType: ReferralHubLoanType::PersonalLoan,
                            feeType: ReferralHubFeeType::Percentage,
                            description: '',
                            fees: collect([
                                new PercentageFeeData(
                                    amount: 200.5,
                                    maximum: Money::make(2000),
                                ),
                            ])
                        ),
                    ]
                ));

        expect($data = ReferralFeeData::fromReferralHub($this->referralHub->refresh())->first())
            ->loanType->toBe(ReferralHubLoanType::PersonalLoan)
            ->feeType->toBe(ReferralHubFeeType::Percentage)
            ->and($data->fees->first())
            ->amount->toBe(200.5)
            ->maximum->toFloat()->toBe(2000.0);
    });
});
