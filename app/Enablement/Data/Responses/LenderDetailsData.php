<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\LenderData;
use App\Enablement\Enums\BrokerageMethod;
use App\Enums\YesNo;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\AppLoanType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LenderDetailsData extends Data
{
    public function __construct(
        public ?LenderData $lender,
        public ?string $otherLenderName,
        public Money $requiredAmount,
        public Money $totalAmountFinanced,
        public ?Money $monthlyRepayment,
        public ?Money $regularRepayment,
        public bool $isRegularRepaymentAdjusted,
        public ?string $loanReference,
        public bool $financeForBusinessPurpose,
        public ?LoanType $loanProduct,
        public ?AppLoanType $loanType,
        public int $paymentTerm,
        public ?int $paymentTermInMonths,
        public ?PersonalLoanReason $personalLoanReason,
        public ?FixedPayment $balloon,
        public ?float $loanRate,
        public ?float $baseRate,
        public bool $isEffectiveRateAdjusted,
        public BrokerageMethod $brokerageMethod,
        public FixedPayment $brokerageExGst,
        public FixedPayment $brokerageIncGst,
        public Frequency $paymentFrequency,
        public ?PaymentTerm $paymentTerms,
        public ?Money $monthlyAccountKeepingFee,
        public ?Money $totalCommission,
        public ?string $lenderNotes,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        $isSecured = $loan->isSecured();
        $isCommercial = YesNo::tryFromNull($loan->finance_for_business_purposes)?->toBoolean() ?? false;

        return new self(
            lender: LenderData::tryFrom($loan->actualLender),
            otherLenderName: $loan->other_lender_name,
            requiredAmount: Money::make($loan->actual_required_loan_amount),
            totalAmountFinanced: Money::make($loan->actual_total_amount_financed),
            monthlyRepayment: Money::makeWhen($loan->actual_monthly_payments),
            regularRepayment: $loan->regular_repayment,
            isRegularRepaymentAdjusted: $loan->is_regular_repayment_adjusted,
            loanReference: $loan->actual_lender_reference,
            financeForBusinessPurpose: $isCommercial,
            loanProduct: LoanType::tryFrom($loan->loan_type),
            loanType: $loan->getAppLoanType(),
            personalLoanReason: ! $isCommercial && $loan->isUnsecured()
                ? PersonalLoanReason::tryFromNull($loan->personal_loan_reason)
                : null,
            paymentTerm: $loan->actual_term_payments,
            paymentTermInMonths: $loan->actual_term_months,
            balloon: FixedPayment::fromFixedPayment($loan->balloon),
            loanRate: $loan->actual_customer_rate,
            baseRate: $loan->actual_base_rate,
            isEffectiveRateAdjusted: $loan->is_effective_rate_adjusted,
            brokerageMethod: BrokerageMethod::fromFinancialMethodAndGstMethod(
                $loan->brokerage_method,
                $loan->brokerage_gst_method,
            ),
            brokerageExGst: FixedPayment::fromFixedPayment($loan->brokerage_ex_gst),
            brokerageIncGst: FixedPayment::fromFixedPayment($loan->brokerage_inc_gst),
            paymentFrequency: Frequency::tryFromNull($loan->actual_payment_frequency) ?: Frequency::monthly(),
            paymentTerms: PaymentTerm::tryFrom($loan->actual_payment_terms),
            monthlyAccountKeepingFee: Money::makeWhen($loan->actual_account_fee),
            totalCommission: Money::makeWhen($loan->total_commissions),
            lenderNotes: $loan->submission_comments,
        );
    }
}
