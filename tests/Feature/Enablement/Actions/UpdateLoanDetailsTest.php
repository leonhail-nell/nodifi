<?php

declare(strict_types=1);

use App\Enablement\Actions\UpdateLoanDetails;
use App\Enablement\Data\Responses\FundingInsuranceData;
use App\Enablement\Data\Responses\PayoutData;
use App\Enums\LenderSlug;
use App\Enums\LoanTerm;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(UpdateLoanDetails::class);

    $this->fundingInsurance = new FundingInsuranceData(
        establishmentFee: Money::make('2000'),
        establishmentFeeFinanced: true,
        ppsrFee: Money::make('0'),
        ppsrFeeFinanced: false,
        riskFee: Money::make('500'),
        riskFeeFinanced: true,
        originationFee: Money::make('1000'),
        originationFeeFinanced: false,
        otherBankFees: Money::make('100'),
        otherBankFeesFinanced: true,
        totalBankFees: null,
        totalFinancedFees: null,
        totalUpfrontFees: null,
        lenderRebate: Money::make('1000'),
        nafBeforeInsurance: null
    );

    $this->payout = new PayoutData(
        payoutQuote: Money::make('1000'),
        actualPayoutAmount: Money::make('1000'),
        payoutExpiry: Date::parse('2023-01-01'),
        actualPayoutDate: Date::parse('2023-01-01'),
    );
});

describe(UpdateLoanDetails::class, function () {
    it('updates loans resource successfully', function () {
        $loan = $this->action->__invoke(
            requiredLoanAmount: Money::make('3000'),
            loan: Loan::factory()->create(),
            lender: $lender = Lender::factory()->create(),
            otherLenderName: null,
            loanReference: 'A-01234567',
            loanTerm: LoanTerm::TERM_48_MONTHS,
            balloon: Money::make('1000'),
            baseRate: 2.50,
            loanRate: 1.50,
            brokerage: Money::make('500'),
            paymentFrequency: Frequency::monthly(),
            paymentTerms: PaymentTerm::inArrears(),
            monthlyRepayment: Money::make('200'),
            monthlyAccountFees: Money::make('500'),
            saleType: SaleType::dealer(),
            personalLoanReason: PersonalLoanReason::education(),
            fundingInsurance: $this->fundingInsurance,
            payout: $this->payout,
            lenderNotes: 'This is a lender notes',
        );

        expect($loan)
            ->actual_lender_id->toBe($lender->id)
            ->other_lender_name->toBeNull()
            ->actual_lender_reference->toBe('A-01234567')
            ->actual_term_months->toBe(LoanTerm::TERM_48_MONTHS->value)
            ->actual_balloon->toBe(1000.0)
            ->actual_customer_rate->toBe(1.50)
            ->actual_base_rate->toBe(2.50)
            ->actual_broker_commission_inc_gst->toBe(500.0)
            ->actual_payment_frequency->toBe(Frequency::monthly()->value)
            ->actual_payment_terms->toBe(PaymentTerm::inArrears()->value)
            ->actual_monthly_payments->toBe(200.0)
            ->actual_account_fee->toBe(500.0)
            ->sale_type->toBe(SaleType::dealer()->value)
            ->personal_loan_reason->toBeNull()
            ->actual_broker_fee->toBe(1000.0)
            ->origination_fee_financed->toBeFalse()
            ->actual_lender_rebate->toBe(1000.0)
            ->actual_bank_fees->toBe(2000.0)
            ->bank_fees_financed->toBeTrue()
            ->actual_risk_fee->toBe(500.0)
            ->risk_fee_financed->toBeTrue()
            ->actual_ppsr_fee->toBe(0.0)
            ->ppsr_fee_financed->toBeFalse()
            ->actual_other_bank_fees->toBe(100.0)
            ->other_bank_fees_financed->toBeTrue()
            ->payout_quote->toBe(1000.0)
            ->payout_expiry->toDateTimeString()->toBe('2023-01-01 00:00:00')
            ->actual_payout_amount->toBe(1000.0)
            ->submission_comments->toBe('This is a lender notes');
    });

    it('will allows the user to update loan values if given parameter is null', function () {
        $loan = app(UpdateLoanDetails::class)->__invoke(
            loan: Loan::factory()->unsecured()->consumer()->create(),
            requiredLoanAmount: null,
            lender: null,
            otherLenderName: null,
            loanReference: null,
            loanTerm: null,
            balloon: null,
            baseRate: null,
            loanRate: null,
            brokerage: null,
            paymentFrequency: null,
            paymentTerms: null,
            monthlyRepayment: null,
            monthlyAccountFees: null,
            saleType: null,
            personalLoanReason: null,
            fundingInsurance: null,
            payout: null,
            lenderNotes: null,
        );

        expect($loan)
            ->actual_lender_id->toBeNull()
            ->other_lender_name->toBeNull()
            ->actual_lender_reference->toBeNull()
            ->actual_term_months->toBeNull()
            ->actual_balloon->toBeNull()
            ->actual_customer_rate->toBeNull()
            ->actual_base_rate->toBeNull()
            ->actual_broker_commission_inc_gst->toBeNull()
            ->actual_payment_frequency->toBeNull()
            ->actual_payment_terms->toBeNull()
            ->actual_monthly_payments->toBeNull()
            ->actual_account_fee->toBeNull()
            ->sale_type->toBeNull()
            ->personal_loan_reason->toBeNull()
            ->actual_broker_fee->toBeNull()
            ->actual_lender_rebate->toBeNull()
            ->actual_bank_fees->toBeNull()
            ->actual_risk_fee->toBeNull()
            ->actual_ppsr_fee->toBeNull()
            ->actual_other_bank_fees->toBeNull()
            ->payout_quote->toBeNull()
            ->payout_expiry->toBeNull()
            ->actual_payout_amount->toBeNull()
            ->submission_comments->toBeNull();

        expect($loan->application)
            ->actual_early_payout_date->toBeNull();
    });

    it('updates can set the other lender name when option selected', function (Lender $lender, ?string $expectedLenderName) {
        $loan = $this->action->__invoke(
            requiredLoanAmount: Money::make('3000'),
            loan: Loan::factory()->create(),
            lender: $lender,
            otherLenderName: 'Other Lender',
            loanReference: 'A-01234567',
            loanTerm: LoanTerm::TERM_48_MONTHS,
            balloon: Money::make('1000'),
            baseRate: 2.50,
            loanRate: 1.50,
            brokerage: Money::make('500'),
            paymentFrequency: Frequency::monthly(),
            paymentTerms: PaymentTerm::inArrears(),
            monthlyRepayment: Money::make('200'),
            monthlyAccountFees: Money::make('500'),
            saleType: SaleType::dealer(),
            personalLoanReason: PersonalLoanReason::education(),
            fundingInsurance: $this->fundingInsurance,
            payout: $this->payout,
            lenderNotes: 'This is a lender notes',
        );

        expect($loan)
            ->actual_lender_id->toBe($lender->id)
            ->other_lender_name->toBe($expectedLenderName);
    })->with([
        'Other Lender set with name' => [fn () => Lender::where('slug', LenderSlug::Other)->first(), 'Other Lender'],
        'Other Lender not set with name' => [fn () => Lender::factory()->create(), null],
    ]);
});
