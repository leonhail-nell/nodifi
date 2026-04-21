<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\SplitCalculator;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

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

it('can take an agreement rather than using associated_referral_hub_agreement', function () {
    $agreement = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create();

    $loan = Loan::factory()
        ->for(Application::factory()->withTickNFlick()->create())
        ->create([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1000,
            'actual_broker_fee' => 1000,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]);

    expect(SplitCalculator::fromLoan($loan)->toFloat())->toBe(0.0)
        ->and(SplitCalculator::fromLoanAndAgreement($loan, $agreement)->toFloat())->toBe(200.0);
});

it('applies aggregator upfront split to the partner split amount', function () {
    $introducer = User::factory()
        ->withDefaultGroup()
        ->create();

    // Set aggregator_upfront_split to 10% on the group
    $introducer->defaultGroup->update([
        'aggregator_upfront_split' => 10.0,
    ]);

    $agreement = ReferralHubAgreement::factory()
        ->has(ReferralHubAgreementFee::factory()->consumerAsset()->percentage(), 'fees')
        ->create([
            'group_id' => $introducer->defaultGroup->id,
        ]);

    $loan = Loan::factory()
        ->for(Application::factory()->withTickNFlick()->create([
            'referred_to_id' => $agreement->referral_hub_id,
            'referred_by_id' => $introducer->id,
            'group_id' => $introducer->defaultGroup->id, // Ensure the group is associated with the application
        ]))
        ->create([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::No->value,
            'actual_broker_commission_inc_gst' => 1000,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]);

    // With a $1000 commission, 20% partner split, and 10% aggregator split:
    // 1. Aggregator split: $1000 * 0.1 = $100
    // 2. Remaining: $1000 - $100 = $900
    // 3. Partner amount: 10% of $900 = $90
    // 4. Broker retains: $720

    expect(SplitCalculator::fromLoan($loan)->toFloat())
        ->toBe(90.0)
        ->and($loan->application->actualPartnerSplit)->toBe(90.0);
});

it('handles a co-pilot application with processing only split set on the introducer with different loan amounts', function (float $loanAmount, float $expectedSplit) {
    $introducer = User::factory()
        ->active()
        ->withDefaultGroup()
        ->create();

    $agreement = ReferralHubAgreement::factory()
        ->for(ReferralHub::factory()->create([
            'loan_types' => [
                ReferralHubLoanType::CommercialAssetCopilot->value,
                ReferralHubLoanType::CommercialAssetCopilotProcessing->value,
            ],
        ]))
        ->has(ReferralHubAgreementFee::factory()->coPilot()->percentage(), 'fees')
        ->has(ReferralHubAgreementFee::factory()->coPilotProcessing()->flatFee(), 'fees')
        ->create([
            'group_id' => $introducer->defaultGroup->id,
        ]);

    // Set flag for introducer to only process co-pilot applications
    $introducer->defaultGroup->settings->usesCoPilotProcessing = true;
    $introducer->defaultGroup->save();

    $loan = Loan::factory()
        ->for(Application::factory()
            ->withCompanyLead([
                'form' => Form::afxCoPilot()->value,
            ])->create([
                'referred_to_id' => $agreement->referral_hub_id,
                'referred_by_id' => $introducer->id,
            ]))
        ->createQuietly([
            'loan_type' => LoanType::assetFinance(),
            'finance_for_business_purposes' => YesNo::Yes->value,
            'actual_required_loan_amount' => $loanAmount,
            'actual_broker_commission_inc_gst' => 1000,
            'actual_broker_fee' => 0,
            'actual_lender_rebate' => 0,
            'actual_partner_split' => null,
        ]);

    expect(SplitCalculator::fromLoan($loan)->toFloat())
        ->toBe($expectedSplit)
        ->and($loan->application->actualPartnerSplit)->toBe($expectedSplit);
})->with([
    'Loan amount below 1k' => [500, 100.0],
    'Loan amount above 1k' => [500_000, 500.0],
]);
