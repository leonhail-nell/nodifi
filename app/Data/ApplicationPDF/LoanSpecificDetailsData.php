<?php

declare(strict_types=1);

namespace App\Data\ApplicationPDF;

use App\Enums\LoanTerm;
use App\Enums\YesNo;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\AppLoanType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class LoanSpecificDetailsData
{
    public function __construct(
        public string $lender,
        public string $otherLenderName,
        public string $loanReference,
        public bool $financeForBusinessPurpose,
        public AppLoanType $loanType,
        public LoanTerm $loanTerm,
        public ?Money $balloon,
        public float $loanRate,
        public float $baseRate,
        public ?Money $brokerageIncGst,
        public Frequency $paymentFrequency,
        public PaymentTerm $paymentTerms,
        public ?Money $monthlyAccountKeepingFee,
        public ?Money $monthlyRepayment,
        public HtmlString $lenderNotes,
    ) {}

    public static function fromLoan(?Loan $loan): self
    {
        abort_if(is_null($loan), 400, 'Application has no loan attached');

        return new self(
            lender: $loan->actualLender?->name ?: '',
            otherLenderName: $loan->other_lender_name ?: '',
            loanReference: $loan->actual_lender_reference ?: '',
            financeForBusinessPurpose: YesNo::from($loan->finance_for_business_purposes ?: YesNo::No->value)->toBoolean(),
            loanType: AppLoanType::tryFrom($loan->application?->appLoanType()) ?: AppLoanType::consumerAsset(),
            loanTerm: LoanTerm::tryFrom($loan->actual_term_months ?: 0) ?: LoanTerm::TERM_60_MONTHS,
            balloon: Money::makeWhen($loan->actual_balloon),
            loanRate: $loan->actual_customer_rate ?: 0,
            baseRate: $loan->actual_base_rate ?: 0,
            brokerageIncGst: Money::makeWhen($loan->actual_broker_commission_inc_gst),
            paymentFrequency: Frequency::tryFrom($loan->actual_payment_frequency) ?: Frequency::monthly(),
            paymentTerms: PaymentTerm::tryFrom($loan->actual_payment_terms) ?: PaymentTerm::inArrears(),
            monthlyAccountKeepingFee: Money::makeWhen($loan->actual_account_fee),
            monthlyRepayment: Money::makeWhen($loan->actual_monthly_payments),
            lenderNotes: Str::of($loan->submission_comments ?: '')->toHtmlString(),
        );
    }

    public function toArray(): array
    {
        return [
            'lender' => $this->lender,
            'otherLenderName' => $this->otherLenderName,
            'loanReference' => $this->loanReference,
            'financeForBusinessPurpose' => YesNo::fromBooleanValue($this->financeForBusinessPurpose)?->value ?: YesNo::No->value,
            'loanType' => $this->loanType->value,
            'loanTerm' => $this->loanTerm->value,
            'balloon' => $this->balloon?->toDollars(),
            'loanRate' => $this->loanRate,
            'baseRate' => $this->baseRate,
            'brokerageIncGst' => $this->brokerageIncGst?->toDollars(),
            'paymentFrequency' => $this->paymentFrequency->value,
            'paymentTerms' => $this->paymentTerms->value,
            'monthlyAccountKeepingFee' => $this->monthlyAccountKeepingFee?->toDollars(),
            'monthlyRepayment' => $this->monthlyRepayment?->toDollars(),
            'lenderNotes' => $this->lenderNotes,
        ];
    }
}
