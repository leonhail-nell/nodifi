<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementTerms;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Actions\Agreement\CreatePendingReferralHubAgreement;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\User;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
        GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
    ]);

    $group = Group::factory()->withBrokerDetails()->create();

    $group->users()->saveMany([
        $this->user = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $group->id,
        ]),
    ]);

    $this->hub = ReferralHub::factory()->open()->create();

    $this->hub->group->users()->saveMany([
        $this->hubUser = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $group->id,
        ]),
    ]);
});

describe(CreatePendingReferralHubAgreement::class, function () {
    it('will create a referral hub agreement and fees', function () {
        $terms = ReferralHubAgreementTerms::factory()->available()->create();

        expect($referralHubAgreement = app(CreatePendingReferralHubAgreement::class)
            ->__invoke(
                user: $this->hubUser,
                group: $this->user->defaultGroup,
                referralHub: $this->hub,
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
        )->toBeInstanceOf(ReferralHubAgreement::class)
            ->and($referralHubAgreement)
            ->group_id->toBe($this->user->defaultGroup->id)
            ->executed_by_id->toBeNull()
            ->executed_at->toBeNull()
            ->fees->toHaveCount(2)
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->rendered_terms->not->toBeNull();

        expect($fees1 = $referralHubAgreement->fees->first())
            ->referral_hub_agreement_id->toBe($referralHubAgreement->id)
            ->loan_type->toBe(ReferralHubLoanType::ConsumerAsset)
            ->fee_type->toBe(ReferralHubFeeType::FlatFee)
            ->and($fees1->flat_fees->first()->toArray())
            ->minimumNaf->value->toBe('900.00')
            ->feePaid->value->toBe('200.00')
            ->maximumNaf->value->toBe('4000.00')
            ->percentage_fees->toBeNull();

        expect($fees2 = $referralHubAgreement->fees->last())
            ->referral_hub_agreement_id->toBe($referralHubAgreement->id)
            ->loan_type->toBe(ReferralHubLoanType::PersonalLoan)
            ->fee_type->toBe(ReferralHubFeeType::Percentage)
            ->and($fees2->percentage_fees->first()->toArray())
            ->amount->toBe(200.5)
            ->maximum->value->toBe('2000.00');
    });
});
