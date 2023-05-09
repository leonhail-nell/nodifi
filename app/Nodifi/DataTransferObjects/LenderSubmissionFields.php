<?php

declare(strict_types=1);

namespace App\Nodifi\DataTransferObjects;

use App\Models\Application\Loan;
use App\Nodifi\Enum\LenderSubmissionType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\DataTransferObject\DataTransferObject;

class LenderSubmissionFields extends DataTransferObject
{
    public Money $balloon;

    public Money $brokerCommissionIncGst;

    public Money $brokerFee;

    public Money $establishmentFee;

    public float $interestRate;

    public Money $monthlyPayments;

    public Frequency $paymentFrequency;

    public PaymentTerm $paymentTerms;

    public Money $requiredLoanAmount;

    public Money $totalAmountFinanced;

    public int $termMonths;

    public LenderSubmissionType $type;

    public bool $secured;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'balloon' => Money::make(Arr::get($parameters, 'balloon')),
            'brokerCommissionIncGst' => Money::make(Arr::get($parameters, 'brokerCommissionIncGst')),
            'brokerFee' => Money::make(Arr::get($parameters, 'brokerFee')),
            'establishmentFee' => Money::make(Arr::get($parameters, 'establishmentFee')),
            'interestRate' => (float) (Arr::get($parameters, 'interestRate') ?: 0),
            'monthlyPayments' => Money::make(Arr::get($parameters, 'monthlyPayments')),
            'paymentFrequency' => Frequency::from(Arr::get($parameters, 'paymentFrequency')),
            'paymentTerms' => PaymentTerm::from(Arr::get($parameters, 'paymentTerms')),
            'requiredLoanAmount' => Money::make(Arr::get($parameters, 'requiredLoanAmount')),
            'totalAmountFinanced' => Money::make(Arr::get($parameters, 'totalAmountFinanced')),
            'type' => LenderSubmissionType::from(Arr::get($parameters, 'type')),
        ]));
    }

    public static function fromModel(Loan $loan): self
    {
        return new static([
            'balloon' => data_get($loan, "{$loan->target_prefix}_balloon"),
            'brokerCommissionIncGst' => data_get($loan, "{$loan->target_prefix}_broker_commission_inc_gst"),
            'brokerFee' => data_get($loan, "{$loan->target_prefix}_broker_fee"),
            'establishmentFee' => data_get($loan, "{$loan->target_prefix}_bank_fees"),
            'interestRate' => data_get($loan, 'actual_writing_rate'),
            'monthlyPayments' => data_get($loan, "{$loan->target_prefix}_monthly_payments"),
            'paymentTerms' => data_get($loan, "{$loan->target_prefix}_payment_tergs", PaymentTerm::inArrears()),
            'termMonths' => data_get($loan, "{$loan->target_prefix}_term_months"),
            'totalAmountFinanced' => Money::make($loan->actual_total_amount_financed ?: $loan->requested_required_loan_amount),
            'type' => $loan->target_prefix,
            'paymentFrequency' => ($loan->application->target?->isAssister() ?: false)
                ? $loan->actual_payment_frequency
                : $loan->requested_payment_frequency,
            'requiredLoanAmount' => ($loan->application->target?->isAssister() ?: false)
                ? $loan->actual_required_loan_amount
                : $loan->requested_required_loan_amount,
            'secured' => $loan->isSecured(),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'balloon' => $this->balloon->toDecimal(),
            'brokerCommissionIncGst' => $this->brokerCommissionIncGst->toDecimal(),
            'brokerFee' => $this->brokerFee->toDecimal(),
            'establishmentFee' => $this->establishmentFee->toDecimal(),
            'interestRate' => (float) $this->interestRate,
            'monthlyPayments' => $this->monthlyPayments->toDecimal(),
            'paymentFrequency' => (string) $this->paymentFrequency,
            'paymentTerms' => (string) $this->paymentTerms,
            'requiredLoanAmount' => $this->requiredLoanAmount->toDecimal(),
            'totalAmountFinanced' => $this->totalAmountFinanced->toDecimal(),
            'type' => (string) $this->type,
            'secured' => (string) $this->secured,
        ]);
    }

    public function termYears(): int
    {
        return (int) floor($this->termMonths / 12);
    }
}
