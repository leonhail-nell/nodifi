<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub as ApplicationReferralHub;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Actions\RealignReferralHubFees;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    ReferralHubAgreementTerms::factory()
        ->available()
        ->create();

    $this->loanTypes = [
        ReferralHubLoanType::CommercialAsset,
        ReferralHubLoanType::PersonalLoan,
        ReferralHubLoanType::NovatedLease,
    ];

    $this->hub = ApplicationReferralHub::factory()
        ->open()
        ->create([
            'name' => 'My Legendary Hub',
            'loan_types' => $this->loanTypes,
        ]);
});

describe(ApplicationReferralHub::class, function () {
    it('will setup the default fees for a hub with no fees set on it', function () {
        app(RealignReferralHubFees::class)->__invoke($this->hub);

        expect($this->hub->refresh()->fees)
            ->toHaveCount(3)
            ->each(fn ($fee) => $fee->loan_type->toBeIn($this->loanTypes))
            ->and($this->hub->fees->firstWhere('loan_type', ReferralHubLoanType::PersonalLoan))
            ->flat_fees->toHaveCount(2)
            ->and($this->hub->fees->firstWhere('loan_type', ReferralHubLoanType::NovatedLease))
            ->flat_fees->toHaveCount(1)
            ->and($this->hub->fees->firstWhere('loan_type', ReferralHubLoanType::CommercialAsset))
            ->flat_fees->toHaveCount(4);
    });

    it('will remove the orphaned fees when removed from the hub', function () {
        app(RealignReferralHubFees::class)->__invoke($this->hub, collect([
            ReferralHubLoanType::PersonalLoan->value,
            ReferralHubLoanType::NovatedLease->value,
        ]));

        expect($this->hub->refresh()->fees)
            ->toHaveCount(2)
            ->each(fn ($fee) => $fee->loan_type->not->toBe(ReferralHubLoanType::CommercialAsset));
    });

    it('will add new fees when additional types added to the hub', function () {
        app(RealignReferralHubFees::class)->__invoke($this->hub, collect([
            ...collect($this->loanTypes)->map->value,
            ReferralHubLoanType::BusinessFunding->value,
            ReferralHubLoanType::ConsumerAsset->value,
        ]));

        expect($this->hub->refresh()->fees)
            ->toHaveCount(5)
            ->each(fn ($fee) => $fee->loan_type->toBeIn([
                ...$this->loanTypes,
                ReferralHubLoanType::BusinessFunding,
                ReferralHubLoanType::ConsumerAsset,
            ]));
    });

    it('will handle both the addition and removal of types to the hub without resetting any existing fees set', function () {
        app(RealignReferralHubFees::class)->__invoke($this->hub);

        $this->hub->refresh()->fees->firstWhere('loan_type', ReferralHubLoanType::PersonalLoan)->update([
            'flat_fees' => FlatFeeData::collection([
                new FlatFeeData(
                    minimumNaf: Money::make(0),
                    maximumNaf: Money::make(24_000),
                    feePaid: Money::make(350)
                ),
                new FlatFeeData(
                    minimumNaf: Money::make(24_001),
                    maximumNaf: Money::make(54_000),
                    feePaid: Money::make(420)
                ),
                new FlatFeeData(
                    minimumNaf: Money::make(54_001),
                    feePaid: Money::make(69)
                ),
            ]),
        ]);

        app(RealignReferralHubFees::class)->__invoke($this->hub, collect([
            ReferralHubLoanType::BusinessFunding->value,
            ReferralHubLoanType::PersonalLoan->value,
        ]));

        expect($this->hub->refresh()->fees)
            ->toHaveCount(2)
            ->each(fn ($fee) => $fee->loan_type->toBeIn([
                ReferralHubLoanType::BusinessFunding,
                ReferralHubLoanType::PersonalLoan,
            ]))
            ->and($this->hub->fees)
            ->firstWhere('loan_type', ReferralHubLoanType::PersonalLoan)
            ->flat_fees->toHaveCount(3);
    });
});
