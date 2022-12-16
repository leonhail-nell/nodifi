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

    public Money $monthlyPayments;

    public Frequency $paymentFrequency;

    public PaymentTerm $paymentTerms;

    public Money $requiredLoanAmount;

    public int $termMonths;

    public LenderSubmissionType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'balloon' => Money::make(Arr::get($parameters, 'balloon')),
            'brokerCommissionIncGst' => Money::make(Arr::get($parameters, 'brokerCommissionIncGst')),
            'brokerFee' => Money::make(Arr::get($parameters, 'brokerFee')),
            'monthlyPayments' => Money::make(Arr::get($parameters, 'monthlyPayments')),
            'paymentFrequency' => Frequency::from(Arr::get($parameters, 'paymentFrequency')),
            'paymentTerms' => PaymentTerm::from(Arr::get($parameters, 'paymentTerms')),
            'requiredLoanAmount' => Money::make(Arr::get($parameters, 'requiredLoanAmount')),
            'type' => LenderSubmissionType::from(Arr::get($parameters, 'type')),
        ]));
    }

    public static function fromModel(Loan $loan): self
    {
        $prefix = $loan->application->targetField();

        return new static([
            'balloon' => data_get($loan, "{$prefix}_balloon"),
            'brokerCommissionIncGst' => data_get($loan, "{$prefix}_broker_commission_inc_gst"),
            'brokerFee' => data_get($loan, "{$prefix}_broker_fee"),
            'monthlyPayments' => data_get($loan, "{$prefix}_monthly_payments"),
            'paymentTerms' => data_get($loan, "{$prefix}_payment_terms", PaymentTerm::inArrears()),
            'termMonths' => data_get($loan, "{$prefix}_term_months"),
            'type' => $prefix,
            'paymentFrequency' => (optional($loan->application->target)->isAssister() ?: false)
                ? $loan->actual_payment_frequency
                : $loan->requested_payment_frequency,
            'requiredLoanAmount' => (optional($loan->application->target)->isAssister() ?: false)
                ? $loan->actual_required_loan_amount
                : $loan->requested_required_loan_amount,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'balloon' => $this->balloon->toDecimal(),
            'brokerCommissionIncGst' => $this->brokerCommissionIncGst->toDecimal(),
            'brokerFee' => $this->brokerFee->toDecimal(),
            'monthlyPayments' => $this->monthlyPayments->toDecimal(),
            'paymentFrequency' => (string) $this->paymentFrequency,
            'paymentTerms' => (string) $this->paymentTerms,
            'requiredLoanAmount' => $this->requiredLoanAmount->toDecimal(),
            'type' => (string) $this->type,
        ]);
    }
}
