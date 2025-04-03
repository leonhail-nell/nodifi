<?php

declare(strict_types=1);

use App\Enablement\Data\UpdateLoanDetailsData;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('maps values from a loan', function () {
    $loan = Loan::factory()->withApplication()->create([
        'product_type' => ProductType::InsurancePremiumFunding,
        'actual_required_loan_amount' => 100_000,
        'actual_lender_id' => ($lender = Lender::factory()->create())->id,
        'other_lender_name' => 'other lender',
        'actual_lender_reference' => 'loan reference',
        'actual_term_months' => 123,
        'actual_term_payments' => 456,
        'actual_balloon' => 111,
        'balloon_percentage' => 12,
        'balloon_method' => FinancialMethod::Dollar,
        'actual_customer_rate' => 5.6,
        'actual_base_rate' => 7.2,
        'actual_broker_commission_inc_gst' => 222,
        'brokerage_method' => FinancialMethod::Dollar,
        'brokerage_gst_method' => GstMethod::IncGst,
        'brokerage_percentage' => 1.2,
        'actual_payment_frequency' => Frequency::fortnightly()->value,
        'actual_payment_terms' => PaymentTerm::inAdvance()->value,
        'actual_monthly_payments' => 333,
        'actual_account_fee' => 444,
        'sale_type' => SaleType::dealer()->value,
        'actual_broker_fee' => 555,
        'origination_fee_financed' => true,
        'actual_lender_rebate' => 666,
        'actual_bank_fees' => 777,
        'bank_fees_financed' => true,
        'actual_risk_fee' => 888,
        'risk_fee_financed' => false,
        'actual_ppsr_fee' => 999,
        'ppsr_fee_financed' => true,
        'actual_other_bank_fees' => 1111,
        'other_bank_fees_financed' => false,
        'personal_loan_reason' => PersonalLoanReason::debtConsolidation()->value,
        'submission_comments' => 'lender notes',
        'is_gst_exempt' => true,
        'gst_free_amount' => new Money(2222),
        'is_car_loan' => true,
        'lct_applies' => false,
        'is_fuel_efficient' => true,
    ]);

    expect(UpdateLoanDetailsData::fromApplication($loan->application))
        ->productType->toBe(ProductType::InsurancePremiumFunding)
        ->lender->id->toBe($lender->id)
        ->otherLender->toBe('other lender')
        ->loanReference->toBe('loan reference')
        ->lenderNotes->toBe('lender notes')
        ->personalLoanReason->toBe(PersonalLoanReason::debtConsolidation())
        ->requiredLoanAmount->toFloat()->toBe(100_000.0)
        ->paymentTerm->toBe(456)
        ->balloon->amount->toFloat()->toBe(111.0)
        ->baseRate->toBe(7.2)
        ->loanRate->toBe(5.6)
        ->brokerageAmountIncGst->toFloat()->toBe(222.0)
        ->brokerageAmountExGst->toFloat()->toBe(201.82)
        ->brokeragePercentageExGst->toFloat()->toBe(0.2)
        ->paymentFrequency->toBe(Frequency::fortnightly())
        ->paymentTerms->toBe(PaymentTerm::inAdvance())
        ->monthlyRepayment->toFloat()->toBe(333.0)
        ->monthlyAccountFees->toFloat()->toBe(444.0)
        ->saleType->toBe(SaleType::dealer())
        ->isGstExempt->toBeTrue()
        ->gstFreeAmount->toFloat()->toBe(2222.0)
        ->isCarLoan->toBeTrue()
        ->lctApplies->toBeFalse()
        ->isFuelEfficient->toBeTrue()
        ->establishmentFee->toFloat()->toBe(777.0)
        ->establishmentFeeFinanced->toBeTrue()
        ->riskFee->toFloat()->toBe(888.0)
        ->riskFeeFinanced->toBeFalse()
        ->ppsrFee->toFloat()->toBe(999.0)
        ->ppsrFeeFinanced->toBeTrue()
        ->otherBankFees->toFloat()->toBe(1111.0)
        ->otherBankFeesFinanced->toBeFalse()
        ->originationFee->toFloat()->toBe(555.0)
        ->originationFeeFinanced->toBeTrue()
        ->lenderRebate->toFloat()->toBe(666.0);
});
