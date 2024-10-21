<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\PreferencesAndPriorities\Requests\UpdatePreferencesAndPrioritiesRequest;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\Output;
use App\Data\Data;
use App\Data\Quotes\ResultData;
use App\Enums\LoanTerm;
use App\Models\Application\Lender;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Log;
use Spatie\LaravelData\Optional;

class UpdateLoanData extends Data
{
    public function __construct(
        public Optional|float|null $requested_required_loan_amount,
        public Optional|float|null $requested_balloon,
        public Optional|string|null $personal_loan_reason,
        public Optional|int|null $requested_term_months,
        public Optional|float|null $budgeted_payment_amount,
        public Optional|string|null $requested_payment_frequency,
        public Optional|LoanType|null $loan_type,
        public Optional|float|null $actual_required_loan_amount,
        public Optional|int|null $actual_term_months,
        public Optional|float|null $actual_balloon,
        public Optional|float|null $actual_customer_rate,
        public Optional|float|null $actual_base_rate,
        public Optional|float|null $actual_broker_commission_inc_gst,
        public Optional|string|null $actual_payment_frequency,
        public Optional|string|null $actual_payment_terms,
        public Optional|float|null $actual_account_fee,
        public Optional|float|null $actual_broker_fee,
        public Optional|float|null $actual_bank_fees,
        public Optional|float|null $actual_risk_fee,
        public Optional|float|null $actual_ppsr_fee,
        public Optional|float|null $actual_other_bank_fees,
        public Optional|float|null $actual_monthly_payments,
        public Optional|bool|null $origination_fee_financed,
        public Optional|bool|null $bank_fees_financed,
        public Optional|bool|null $risk_fee_financed,
        public Optional|bool|null $ppsr_fee_financed,
        public Optional|bool|null $other_bank_fees_financed,
    ) {}

    public static function fromUpdatePreferencesAndPrioritiesRequest(
        UpdatePreferencesAndPrioritiesRequest $request,
    ): self {
        return static::defaultOptional([
            'requested_required_loan_amount' => $request->optional(
                'preferences.preferredLoanAmount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            'requested_balloon' => $request->optional(
                'preferences.preferredBalloon',
                fn ($value) => Money::make($value)->toFloat()
            ),
            'personal_loan_reason' => $request->optional('preferences.personalLoanReason'),
            'requested_term_months' => $request->optional('preferences.preferredTerm', fn ($value) => (int) $value),
            'budgeted_payment_amount' => $request->optional(
                'preferences.preferredPayment',
                fn ($value) => Money::make($value)->toFloat()
            ),
            'requested_payment_frequency' => $request->optional('preferences.preferredFrequency'),
        ]);
    }

    public static function fromLoanCalculatorActuals(Input $input, Output $output): self
    {
        return static::defaultOptional([
            'loan_type' => $input->type->toLoanType(),
            'actual_required_loan_amount' => $input->totalFinancedAmount->toFloat(),
            'actual_term_months' => LoanTerm::tryFromNull($input->periods)?->value,
            'actual_balloon' => $input->balloon->amount->toFloat(),
            'actual_customer_rate' => $output->effectiveRate,
            'actual_base_rate' => $input->annualInterestRate->multipliedBy(100)->toFloat(),
            // Loan Calculator is ex-GST, but loan is inc-GST
            'actual_broker_commission_inc_gst' => $input->brokerage->amount->multipliedBy(1.1)->toFloat(),
            'actual_payment_frequency' => (string) $input->paymentFrequency->toFrequencyValue()->value,
            'actual_account_fee' => $input->monthlyFee->toFloat(),
            'actual_monthly_payments' => $output->regularPayment
                ->normaliseFrequency(
                    current: $input->paymentFrequency->toFrequencyValue(),
                    new: Frequency::monthly(),
                )
                ->toFloat(),
            'actual_broker_fee' => $input->brokerageAmount->toFloat(),
            'actual_bank_fees' => $input->upfrontFees->toFloat(),
            'actual_risk_fee' => 0.0,
            'actual_ppsr_fee' => 0.0,
            'actual_other_bank_fees' => 0.0,
            'actual_payment_terms' => $input->paymentTerm->value,

            // We set risk, ppsr, and other fees to false as we can't resolve
            // those values from this calculator.
            'origination_fee_financed' => true,
            'bank_fees_financed' => $input->upfrontFees->isPositive(),
            'risk_fee_financed' => false,
            'ppsr_fee_financed' => false,
            'other_bank_fees_financed' => false,
        ]);
    }

    public static function fromQuoteSettingActuals(QuoteSetting $quoteSetting, Lender $lender): self
    {
        $result = ResultData::fromQuoteSetting($quoteSetting)
            ->first(fn (ResultData $result) => $result->lenderSlug === $lender->slug);

        if (is_null($result)) {
            Log::warning(sprintf('No quote results found for lender `%s`.', $lender->slug));

            return static::defaultOptional();
        }

        return static::defaultOptional([
            'actual_required_loan_amount' => $result->amountFinanced->toFloat(),
            'actual_term_months' => LoanTerm::tryFrom($result->termInMonths)?->value,
            'actual_balloon' => $result->balloon->toFloat(),
            'actual_customer_rate' => (float) $result->customerRate,
            'actual_base_rate' => (float) $result->interestRate,
            'actual_broker_commission_inc_gst' => $result->commission->toFloat(),
            'actual_payment_frequency' => (string) Frequency::monthly(),
            'actual_monthly_payments' => $result->monthlyPayment->toFloat(),
            'actual_account_fee' => $result->monthlyAccountFee->toFloat(),
            'actual_broker_fee' => $result->originationFee->toFloat(),
            'actual_bank_fees' => $result->bankSetupFee->toFloat(),
            'actual_risk_fee' => $result->riskFee->toFloat(),
            'actual_ppsr_fee' => $result->ppsrFee->toFloat(),
            'actual_other_bank_fees' => 0.00,

            // For the results we get back from the quote tool, The broker and
            // bank fees are included in the amount financed, and the other
            // fees are variables on the amount financed.
            'origination_fee_financed' => true,
            'bank_fees_financed' => true,
            'risk_fee_financed' => false,
            'ppsr_fee_financed' => false,
            'other_bank_fees_financed' => false,
        ]);
    }
}
