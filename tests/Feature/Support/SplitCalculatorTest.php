<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\SplitCalculator;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(SplitCalculator::class, function () {
    it('calculates the partner split for flat fees for a tick-n-flick', function () {
        $introducer = User::factory()
            ->withDefaultGroup()
            ->create();

        $agreement = ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory()->consumerAsset()->flatFee(), 'fees')
            ->create([
                'group_id' => $introducer->defaultGroup->id,
            ]);

        $loan = Loan::factory()
            ->for(Application::factory()->withTickNFlick()->create([
                'referred_to_id' => $agreement->referral_hub_id,
                'referred_by_id' => $introducer->id,
            ]))
            ->create([
                'loan_type' => LoanType::assetFinance(),
                'finance_for_business_purposes' => YesNo::No->value,
                'actual_required_loan_amount' => 2_500,
                'actual_partner_split' => null,
            ]);

        expect(SplitCalculator::fromLoan($loan)->toFloat())
            ->toBe(250.0);
    });

    it('calculates a partner split for flat fees when a tick-n-flick and the total naf is more than the highest flat fee', function () {
        $introducer = User::factory()
            ->withDefaultGroup()
            ->create();

        $agreement = ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory()->consumerAsset()->flatFee(), 'fees')
            ->create([
                'group_id' => $introducer->defaultGroup->id,
            ]);

        $loan = Loan::factory()
            ->for(Application::factory()->withTickNFlick()->create([
                'referred_to_id' => $agreement->referral_hub_id,
                'referred_by_id' => $introducer->id,
            ]))
            ->create([
                'loan_type' => LoanType::assetFinance(),
                'finance_for_business_purposes' => YesNo::No->value,
                'actual_required_loan_amount' => 1_000_000,
                'actual_partner_split' => null,
            ]);

        expect(SplitCalculator::fromLoan($loan)->toFloat())
            ->toBe(500.0)
            ->and($loan->application->actualPartnerSplit)->toBe(500.0);
    });

    it('calculates a partner split for percentage fees when a tick-n-flick', function () {
        $introducer = User::factory()
            ->withDefaultGroup()
            ->create();

        $agreement = ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
            ->create([
                'group_id' => $introducer->defaultGroup->id,
            ]);

        $loan = Loan::factory()
            ->for(Application::factory()->withTickNFlick()->create([
                'referred_to_id' => $agreement->referral_hub_id,
                'referred_by_id' => $introducer->id,
            ]))
            ->create([
                'loan_type' => LoanType::assetFinance(),
                'finance_for_business_purposes' => YesNo::No->value,
                'actual_broker_commission_inc_gst' => 1000,
                'actual_broker_fee' => 1000,
                'actual_lender_rebate' => 0,
                'actual_partner_split' => null,
            ]);

        expect(SplitCalculator::fromLoan($loan)->toFloat())
            ->toBe(200.0)
            ->and($loan->application->actualPartnerSplit)->toBe(200.0);
    });

    it('uses the loan actual partner split value for a tick-n-flick even with an associated referral agreement', function () {
        $introducer = User::factory()
            ->withDefaultGroup()
            ->create();

        $agreement = ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
            ->create([
                'group_id' => $introducer->defaultGroup->id,
            ]);

        $loan = Loan::factory()
            ->for(Application::factory()->withTickNFlick()->create([
                'referred_to_id' => $agreement->referral_hub_id,
                'referred_by_id' => $introducer->id,
            ]))
            ->create([
                'loan_type' => LoanType::assetFinance(),
                'finance_for_business_purposes' => YesNo::No->value,
                'actual_broker_commission_inc_gst' => 1000,
                'actual_broker_fee' => 1000,
                'actual_lender_rebate' => 0,
                'actual_partner_split' => 100.5,
            ]);

        expect(SplitCalculator::fromLoan($loan)->toFloat())
            ->toBe(100.5)
            ->and($loan->application->actualPartnerSplit)->toBe(100.5);
    });

    it('uses the co-pilot split calculation when application is a co-pilot', function () {
        $introducer = User::factory()
            ->withDefaultGroup()
            ->create();

        $agreement = ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory()->coPilot()->percentage(), 'fees')
            ->create([
                'group_id' => $introducer->defaultGroup->id,
            ]);

        $loan = Loan::factory()
            ->for(Application::factory()->coPilotApplication()->create([
                'referred_to_id' => $agreement->referral_hub_id,
                'referred_by_id' => $introducer->id,
            ]))
            ->create([
                'loan_type' => LoanType::assetFinance(),
                'finance_for_business_purposes' => YesNo::No->value,
                'actual_broker_commission_inc_gst' => 1000,
                'actual_broker_fee' => 1000,
                'actual_lender_rebate' => 0,
                'actual_partner_split' => 100.5,
            ]);

        expect(SplitCalculator::fromLoan($loan)->toFloat())
            ->toBe(100.5);
    });
});
