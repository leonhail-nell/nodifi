<?php

declare(strict_types=1);

use App\Data\LenderData;
use App\Enablement\Data\Responses\LenderDetailsData;
use App\Enums\LenderSlug;
use App\Enums\LoanTerm;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Enablement');

it('returns lender details data correctly with the correct loan type', function (string $financeForBusinessPurpose, string $loanProduct, string $loanType) {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'requested_required_loan_amount' => 9000,
            'actual_total_amount_financed' => 11714.87,
            'actual_monthly_payments' => 9000,
            'actual_lender_reference' => 'A-01234567',
            'finance_for_business_purposes' => $financeForBusinessPurpose,
            'loan_type' => $loanProduct,
            'personal_loan_reason' => PersonalLoanReason::repairs()->value,
            'actual_term_months' => LoanTerm::TERM_48_MONTHS->value,
            'actual_balloon' => 1000,
            'actual_customer_rate' => 500,
            'actual_base_rate' => 500,
            'actual_broker_commission_inc_gst' => 900,
            'actual_payment_frequency' => Frequency::monthly()->value,
            'actual_payment_terms' => PaymentTerm::inArrears()->value,
            'actual_account_fee' => 1200,
            'actual_broker_fee' => 200,
        ]);

    $loan->actualLender()->associate(
        Lender::firstWhere('slug', LenderSlug::Westpac->value)
    );

    expect(LenderDetailsData::from($loan))
        ->toBeInstanceOf(LenderDetailsData::class)
        ->lender->toBeInstanceOf(LenderData::class)
        ->requiredAmount->toDecimal()->toBe('9000.00')
        ->totalAmountFinanced->toDecimal()->toBe('11714.87')
        ->monthlyRepayment->toDecimal()->toBe('9000.00')
        ->loanReference->toBe('A-01234567')
        ->loanType->value->toBe($loanType)
        ->loanProduct->value->toBe($loanProduct)
        ->loanTerm->toBe(LoanTerm::TERM_48_MONTHS)
        ->loanRate->toBe(500.0)
        ->baseRate->toBe(500.0)
        ->brokerageIncGst->toDecimal()->toBe('900.00')
        ->brokerageFinanced->toDecimal()->toBe('200.00')
        ->paymentFrequency->toBe(Frequency::monthly())
        ->monthlyAccountKeepingFee->toDecimal()->toBe('1200.00')
        ->totalCommission->toDecimal()->toBe('900.00');
})->with([
    'Novated Lease' => ['No', 'Novated Lease', ReferralHubLoanType::NovatedLease->value],
    'Consumer Asset' => ['No', 'Asset Finance', ReferralHubLoanType::ConsumerAsset->value],
    'Personal Loan' => ['No', 'Unsecured', ReferralHubLoanType::PersonalLoan->value],
    'Commercial Asset' => ['Yes', 'Asset Finance', ReferralHubLoanType::CommercialAsset->value],
    'Business Funding' => ['Yes', 'Unsecured', ReferralHubLoanType::BusinessFunding->value],
]);

it('returns lender details data correctly when for a personal loan', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'requested_required_loan_amount' => 9000,
            'actual_total_amount_financed' => 11714.87,
            'actual_monthly_payments' => 9000,
            'actual_lender_reference' => 'A-01234567',
            'finance_for_business_purposes' => 'No',
            'loan_type' => LoanType::unsecured()->value,
            'personal_loan_reason' => PersonalLoanReason::repairs()->value,
            'actual_term_months' => LoanTerm::TERM_48_MONTHS->value,
            'actual_balloon' => 1000,
            'actual_customer_rate' => 500,
            'actual_base_rate' => 500,
            'actual_broker_commission_inc_gst' => 900,
            'actual_payment_frequency' => Frequency::monthly()->value,
            'actual_payment_terms' => PaymentTerm::inArrears()->value,
            'actual_account_fee' => 1200,
            'actual_broker_fee' => 200,
        ]);

    $loan->actualLender()->associate(
        Lender::firstWhere('slug', LenderSlug::Westpac->value)
    );

    expect(LenderDetailsData::from($loan))
        ->toBeInstanceOf(LenderDetailsData::class)
        ->lender->toBeInstanceOf(LenderData::class)
        ->requiredAmount->toDecimal()->toBe('9000.00')
        ->totalAmountFinanced->toDecimal()->toBe('11714.87')
        ->monthlyRepayment->toDecimal()->toBe('9000.00')
        ->loanReference->toBe('A-01234567')
        ->personalLoanReason->toBe(PersonalLoanReason::repairs())
        ->loanType->toBe(ReferralHubLoanType::PersonalLoan)
        ->loanProduct->toBe(LoanType::unsecured())
        ->loanTerm->toBe(LoanTerm::TERM_48_MONTHS)
        ->loanRate->toBe(500.0)
        ->baseRate->toBe(500.0)
        ->brokerageIncGst->toDecimal()->toBe('900.00')
        ->brokerageFinanced->toDecimal()->toBe('200.00')
        ->paymentFrequency->toBe(Frequency::monthly())
        ->monthlyAccountKeepingFee->toDecimal()->toBe('1200.00')
        ->totalCommission->toDecimal()->toBe('900.00');
});
