<?php

declare(strict_types=1);

namespace App\Data\ApplicationPDF;

use App\Data\LenderData;
use App\Enums\LoanTerm;
use App\Enums\YesNo;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\AppLoanType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;

class LoanSpecificDetailsData extends Data
{
    public function __construct(
        public ?string $lender,
        public ?string $otherLenderName,
        public ?string $loanReference,
        public ?YesNo $financeForBusinessPurpose,
        public ?AppLoanType $loanType,
        public ?LoanTerm $loanTerm,
        public ?string $balloon,
        public ?float $loanRate,
        public ?float $baseRate,
        public ?string $brokerageIncGst,
        public ?Frequency $paymentFrequency,
        public ?PaymentTerm $paymentTerms,
        public ?string $monthlyAccountKeepingFee,
        public ?string $monthlyRepayment,
        public ?string $lenderNotes,
    ) {}

    public static function fromLoan(?Loan $loan): self
    {
        return new self(
            lender: LenderData::tryFrom($loan?->actualLender)?->name,
            otherLenderName: $loan?->other_lender_name,
            loanReference: $loan?->actual_lender_reference,
            financeForBusinessPurpose: YesNo::tryFromNull($loan?->finance_for_business_purposes) ?: YesNo::No,
            loanType: AppLoanType::tryFrom($loan?->application?->appLoanType()),
            loanTerm: LoanTerm::tryFromNull($loan?->actual_term_months),
            balloon: Money::makeWhen($loan?->actual_balloon)?->toDollars(),
            loanRate: $loan?->actual_customer_rate,
            baseRate: $loan?->actual_base_rate,
            brokerageIncGst: Money::makeWhen($loan?->actual_broker_commission_inc_gst)?->toDollars(),
            paymentFrequency: Frequency::tryFromNull($loan?->actual_payment_frequency),
            paymentTerms: PaymentTerm::tryFrom($loan?->actual_payment_terms),
            monthlyAccountKeepingFee: Money::makeWhen($loan?->actual_account_fee)?->toDollars(),
            monthlyRepayment: Money::makeWhen($loan?->actual_monthly_payments)?->toDollars(),
            lenderNotes: $loan?->submission_comments,
        );
    }
}
