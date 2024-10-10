<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\PreferencesAndPriorities\Requests\UpdatePreferencesAndPrioritiesRequest;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\Output;
use App\Data\Data;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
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
        public Optional|int|null $actual_term_months,
        public Optional|float|null $actual_balloon,
        public Optional|float|null $actual_customer_rate,
        public Optional|float|null $actual_base_rate,
        public Optional|float|null $actual_broker_commission_inc_gst,
        public Optional|string|null $actual_payment_frequency,
        public Optional|string|null $actual_payment_terms,
        public Optional|float|null $actual_account_fee,
        public Optional|float|null $actual_monthly_payments,
    ) {}

    public static function fromUpdatePreferencesAndPrioritiesRequest(
        UpdatePreferencesAndPrioritiesRequest $request,
    ): self {
        return new self(
            requested_required_loan_amount: $request->optional(
                'preferences.preferredLoanAmount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            requested_balloon: $request->optional(
                'preferences.preferredBalloon',
                fn ($value) => Money::make($value)->toFloat()
            ),
            personal_loan_reason: $request->optional('preferences.personalLoanReason'),
            requested_term_months: $request->optional('preferences.preferredTerm', fn ($value) => (int) $value),
            budgeted_payment_amount: $request->optional(
                'preferences.preferredPayment',
                fn ($value) => Money::make($value)->toFloat()
            ),
            requested_payment_frequency: $request->optional('preferences.preferredFrequency'),
            loan_type: new Optional(),
            actual_term_months: new Optional(),
            actual_balloon: new Optional(),
            actual_customer_rate: new Optional(),
            actual_base_rate: new Optional(),
            actual_broker_commission_inc_gst: new Optional(),
            actual_payment_frequency: new Optional(),
            actual_payment_terms: new Optional(),
            actual_account_fee: new Optional(),
            actual_monthly_payments: new Optional(),
        );
    }

    public static function fromLoanCalculator(Input $input, Output $output): self
    {
        return new self(
            requested_required_loan_amount: new Optional(),
            requested_balloon: new Optional(),
            personal_loan_reason: new Optional(),
            requested_term_months: new Optional(),
            budgeted_payment_amount: new Optional(),
            requested_payment_frequency: new Optional(),
            loan_type: $input->type->toLoanType(),
            actual_term_months: $input->periods,
            actual_balloon: $input->balloon->amount->toFloat(),
            actual_customer_rate: $output->effectiveRate,
            actual_base_rate: $input->annualInterestRate->multipliedBy(100)->toFloat(),
            actual_broker_commission_inc_gst: $input->brokerage->amount->toFloat(),
            actual_payment_frequency: (string) $input->paymentFrequency->toFrequencyValue()->value,
            actual_payment_terms: (string) $input->paymentTerm->value,
            actual_account_fee: $input->monthlyFee->toFloat(),
            actual_monthly_payments: $output->regularPayment->toFloat(),
        );
    }
}
