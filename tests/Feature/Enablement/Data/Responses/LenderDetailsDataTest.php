<?php

declare(strict_types=1);

use App\Data\LenderData;
use App\Enablement\Data\Responses\LenderDetailsData;
use App\Enums\LenderSlug;
use App\Enums\LoanTerm;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\AppLoanType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Enablement');

it('returns lender details data correctly with the correct loan type for Consumer Asset', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'actual_required_loan_amount' => 9000,
            'actual_monthly_payments' => 9000,
            'actual_lender_reference' => 'A-01234567',
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance()->value,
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
        ->totalAmountFinanced->toDecimal()->toBe('9200.00')
        ->monthlyRepayment->toDecimal()->toBe('9000.00')
        ->loanReference->toBe('A-01234567')
        ->loanType->value->toBe(AppLoanType::consumerAsset()->value)
        ->loanProduct->value->toBe(LoanType::assetFinance()->value)
        ->loanRate->toBe(500.0)
        ->baseRate->toBe(500.0)
        ->brokerageIncGst->amount->toDecimal()->toBe('900.00')
        ->paymentFrequency->toBe(Frequency::monthly())
        ->paymentTerm->toBe(LoanTerm::TERM_48_MONTHS->value)
        ->paymentTerms->toBe($loan->isSecured() ? PaymentTerm::inArrears() : null)
        ->monthlyAccountKeepingFee->toDecimal()->toBe('1200.00')
        ->totalCommission->toDecimal()->toBe('1100.00');
});

it('returns lender details data correctly with the correct loan type for Personal Loan', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'actual_required_loan_amount' => 9000,
            'actual_monthly_payments' => 9000,
            'actual_lender_reference' => 'A-01234567',
            'finance_for_business_purposes' => YesNo::No->value,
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
        ->totalAmountFinanced->toDecimal()->toBe('9200.00')
        ->monthlyRepayment->toDecimal()->toBe('9000.00')
        ->loanReference->toBe('A-01234567')
        ->loanType->value->toBe(AppLoanType::personalLoan()->value)
        ->loanProduct->value->toBe(LoanType::unsecured()->value)
        ->loanRate->toBe(500.0)
        ->baseRate->toBe(500.0)
        ->brokerageIncGst->amount->toDecimal()->toBe('900.00')
        ->paymentFrequency->toBe(Frequency::monthly())
        ->paymentTerm->toBe(LoanTerm::TERM_48_MONTHS->value)
        ->paymentTerms->toBe($loan->isSecured() ? PaymentTerm::inArrears() : null)
        ->monthlyAccountKeepingFee->toDecimal()->toBe('1200.00')
        ->totalCommission->toDecimal()->toBe('1100.00');
});

it('returns lender details data correctly with the correct loan type for Commercial Asset', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'actual_required_loan_amount' => 9000,
            'actual_monthly_payments' => 9000,
            'actual_lender_reference' => 'A-01234567',
            'finance_for_business_purposes' => YesNo::Yes->value,
            'loan_type' => LoanType::assetFinance()->value,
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
        ->totalAmountFinanced->toDecimal()->toBe('9200.00')
        ->monthlyRepayment->toDecimal()->toBe('9000.00')
        ->loanReference->toBe('A-01234567')
        ->loanType->value->toBe(AppLoanType::commercialAsset()->value)
        ->loanProduct->value->toBe(LoanType::assetFinance()->value)
        ->loanRate->toBe(500.0)
        ->baseRate->toBe(500.0)
        ->brokerageIncGst->amount->toDecimal()->toBe('900.00')
        ->paymentFrequency->toBe(Frequency::monthly())
        ->paymentTerm->toBe(LoanTerm::TERM_48_MONTHS->value)
        ->paymentTerms->toBe($loan->isSecured() ? PaymentTerm::inArrears() : null)
        ->monthlyAccountKeepingFee->toDecimal()->toBe('1200.00')
        ->totalCommission->toDecimal()->toBe('1100.00');
});

it('returns lender details data correctly with the correct loan type for Business Funding', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'actual_required_loan_amount' => 9000,
            'actual_monthly_payments' => 9000,
            'actual_lender_reference' => 'A-01234567',
            'finance_for_business_purposes' => YesNo::Yes->value,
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
        ->totalAmountFinanced->toDecimal()->toBe('9200.00')
        ->monthlyRepayment->toDecimal()->toBe('9000.00')
        ->loanReference->toBe('A-01234567')
        ->loanType->value->toBe(AppLoanType::businessFunding()->value)
        ->loanProduct->value->toBe(LoanType::unsecured()->value)
        ->loanRate->toBe(500.0)
        ->baseRate->toBe(500.0)
        ->brokerageIncGst->amount->toDecimal()->toBe('900.00')
        ->paymentFrequency->toBe(Frequency::monthly())
        ->paymentTerm->toBe(LoanTerm::TERM_48_MONTHS->value)
        ->paymentTerms->toBe($loan->isSecured() ? PaymentTerm::inArrears() : null)
        ->monthlyAccountKeepingFee->toDecimal()->toBe('1200.00')
        ->totalCommission->toDecimal()->toBe('1100.00');
});

it('returns lender details data correctly when for a personal loan', function () {
    $loan = Loan::factory()
        ->for(Application::factory())
        ->create([
            'actual_required_loan_amount' => 9000,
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
        ->totalAmountFinanced->toDecimal()->toBe('9200.00')
        ->monthlyRepayment->toDecimal()->toBe('9000.00')
        ->loanReference->toBe('A-01234567')
        ->personalLoanReason->toBe(PersonalLoanReason::repairs())
        ->loanType->toBe(AppLoanType::personalLoan())
        ->loanProduct->toBe(LoanType::unsecured())
        ->loanRate->toBe(500.0)
        ->baseRate->toBe(500.0)
        ->brokerageIncGst->amount->toDecimal()->toBe('900.00')
        ->paymentFrequency->toBe(Frequency::monthly())
        ->paymentTerm->toBe(LoanTerm::TERM_48_MONTHS->value)
        ->monthlyAccountKeepingFee->toDecimal()->toBe('1200.00')
        ->totalCommission->toDecimal()->toBe('1100.00');
});
