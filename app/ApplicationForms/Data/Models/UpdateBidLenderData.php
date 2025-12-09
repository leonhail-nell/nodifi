<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\Output;
use App\Data\Data;
use App\Data\Quotes\ResultData;
use App\Enablement\Http\Requests\Bid\UpdateSecondaryLenderRequest;
use App\Enums\BidLenderType;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentTerm;
use Illuminate\Support\Facades\Log;
use Spatie\LaravelData\Optional;

final class UpdateBidLenderData extends Data
{
    public function __construct(
        public Optional|string|null $lender_type,
        public Optional|string|null $lender_name,
        public Optional|string|null $loan_term,
        public Optional|string|null $payment_frequency,
        public Optional|int|null $loan_term_months,
        public Optional|float|null $balloon_amount,
        public Optional|float|null $required_loan_amount,
        public Optional|float|null $total_loan_amount,
        public Optional|float|null $origination_fee,
        public Optional|float|null $establishment_fee,
        public Optional|float|null $risk_fee,
        public Optional|float|null $ppsr_fee,
        public Optional|float|null $monthly_account_fee,
        public Optional|string|null $payment_terms,
        public Optional|float|null $base_rate,
        public Optional|float|null $customer_rate,
        public Optional|float|null $brokerage_commission,
        public Optional|float|null $total_commission,
        public Optional|float|null $monthly_payment,
        public Optional|float|null $regular_repayment,
    ) {}

    public static function fromQuoteSetting(QuoteSetting $quoteSetting, ?Lender $lender): static
    {
        if (is_null($lender)) {
            Log::warning('No lender provided, cannot complete quote calculation.');

            return self::defaultOptional();
        }

        $result = ResultData::fromQuoteSetting($quoteSetting)
            ->first(fn (ResultData $result) => $result->lenderSlug === $lender->slug);

        if (is_null($result)) {
            Log::warning(sprintf('No quote results found for lender `%s`.', $lender->slug));

            return self::defaultOptional();
        }

        return self::defaultOptional([
            'loan_term' => $result->termInMonths,
            'payment_frequency' => Frequency::monthly()->value,
            'loan_term_months' => $result->termInMonths,
            'balloon_amount' => $result->balloon->toFloat(),
            'required_loan_amount' => $result->loanAmount->toDecimal(),
            'total_loan_amount' => $result->amountFinanced->toDecimal(),
            'origination_fee' => $result->originationFee->toDecimal(),
            'establishment_fee' => $result->bankSetupFee->toDecimal(),
            'risk_fee' => $result->riskFee->toDecimal(),
            'ppsr_fee' => $result->ppsrFee->toDecimal(),
            'monthly_account_fee' => $result->monthlyAccountFee->toDecimal(),
            'payment_terms' => $quoteSetting->payment_terms,
            'base_rate' => (float) $result->interestRate,
            'customer_rate' => (float) $result->customerRate,
            'brokerage_commission' => $result->commission->toDecimal(),
            'total_commission' => $result->totalCommission->toDecimal(),
            'monthly_payment' => $result->monthlyPayment->toDecimal(),
            'regular_repayment' => $result->monthlyPayment->toFloat(),
        ]);
    }

    public static function fromAmortisationCalculator(Input $input, Output $output): static
    {
        return static::defaultOptional([
            'loan_term' => $input->periods,
            'loan_term_months' => NormalisePaymentTerm::fromPayments(
                $input->paymentFrequency->toFrequencyValue(),
                $input->periods,
            )->numberOfMonthsInclusive(),
            'payment_frequency' => $input->paymentFrequency->toFrequencyValue()->value,
            'balloon_amount' => $input->balloon->amount->toDecimal(),
            'required_loan_amount' => $input->totalFinancedAmount->toDecimal(),
            'total_loan_amount' => $output->totalAmountFinanced->toDecimal(),
            'origination_fee' => $input->originationFee->toDecimal(),
            'establishment_fee' => $input->establishmentFee->toDecimal(),
            'risk_fee' => $input->riskFee->toDecimal(),
            'ppsr_fee' => $input->ppsrFee->toDecimal(),
            'monthly_account_fee' => $input->monthlyFee->toDecimal(),
            'payment_terms' => $input->paymentTerm->value,
            'base_rate' => $input->annualInterestRate->multipliedBy(100)->toFloat(),
            'customer_rate' => $output->effectiveRate,
            'brokerage_commission' => $input->brokerage->amount->toDecimal(),
            'total_commission' => $input->brokerage->amount->toDecimal(),
            'monthly_payment' => $output->regularPayment
                ->normaliseFrequency(
                    current: $input->paymentFrequency->toFrequencyValue(),
                    new: Frequency::monthly(),
                )
                ->add($input->monthlyFee)
                ->toDecimal(),
            'regular_repayment' => $output->regularPayment->toFloat(),
        ]);
    }

    public static function fromSecondaryLenderRequest(UpdateSecondaryLenderRequest $request): static
    {
        return static::defaultOptional([
            'lender_type' => BidLenderType::Alternative->value,
            'required_loan_amount' => $request->input('requiredLoanAmount'),
            'lender_name' => Lender::find($request->integer('lender'))?->name,
            'loan_term' => $request->input('loanTerm'),
            'loan_term_months' => $request->input('loanTerm'),
            'payment_frequency' => Frequency::monthly()->value,
            'balloon_amount' => $request->input('balloon'),
            'customer_rate' => $request->input('customerRate'),
            'base_rate' => $request->input('baseRate'),
            'brokerage_commission' => $request->input('brokerage'),
            'payment_terms' => $request->input('paymentTerms'),
            'monthly_payment' => $request->input('monthlyRepayment'),
            'regular_repayment' => Money::make($request->input('monthlyRepayment'))->toFloat(),
            'monthly_account_fee' => $request->input('monthlyAccountFees'),
            'origination_fee' => $request->input('originationFee'),
            'establishment_fee' => $request->input('establishmentFee'),
            'risk_fee' => $request->input('riskFee'),
            'ppsr_fee' => $request->input('ppsrFee'),
        ]);
    }

    public static function fromLoan(Loan $loan, BidLenderType $bidLenderType = BidLenderType::Primary): static
    {
        return static::defaultOptional([
            'lender_type' => $bidLenderType->value,
            'lender_name' => $loan->actualLender?->name,
            'lender_logo_class' => $loan->actualLender?->logo,
            'loan_term' => $loan->actual_term_payments,
            'payment_frequency' => Frequency::tryFrom($loan->actual_payment_frequency)?->value ?: Frequency::monthly()->value,
            'loan_term_months' => $loan->actual_term_months,
            'balloon_amount' => $loan->actual_balloon,
            'required_loan_amount' => $loan->actual_required_loan_amount,
            'loan_fees_amount' => $loan->total_bank_fees,
            'total_loan_amount' => $loan->actual_total_amount_financed,
            'origination_fee' => $loan->actual_broker_fee,
            'establishment_fee' => $loan->actual_bank_fees,
            'risk_fee' => $loan->actual_risk_fee,
            'ppsr_fee' => $loan->actual_ppsr_fee,
            'monthly_account_fee' => $loan->actual_account_fee,
            'payment_terms' => $loan->actual_payment_terms,
            'base_rate' => $loan->actual_base_rate,
            'customer_rate' => $loan->actual_customer_rate,
            'brokerage_commission' => $loan->brokerage_inc_gst->amount->nullIfZero()?->toDecimal(),
            'total_commission' => $loan->total_commissions->toDecimal(),
            'monthly_payment' => $loan->actual_monthly_payments,
            'regular_repayment' => $loan->regular_repayment?->toFloat() ?: 0.00,
        ]);
    }
}
