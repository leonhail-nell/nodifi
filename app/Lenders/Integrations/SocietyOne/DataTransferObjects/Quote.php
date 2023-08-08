<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Lenders\Integrations\SocietyOne\Enum\Lookups\LoanType;
use App\Lenders\Integrations\SocietyOne\Enum\RepaymentFrequency;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class Quote extends SubmitApplicationRequest
{
    public Money $amount;

    public string $applicationId;

    public Money $brokerServiceFee;

    public LoanType $loanType;

    public RepaymentFrequency $repaymentFrequency;

    public int $term;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make(Arr::get($parameters, 'amount')),
            'brokerServiceFee' => Money::make(Arr::get($parameters, 'brokerServiceFee')),
            'loanType' => LoanType::from(Arr::get($parameters, 'loanType')),
            'repaymentFrequency' => RepaymentFrequency::from(Arr::get($parameters, 'repaymentFrequency')),
        ]));
    }

    public static function fromModel(Loan $loan, string $applicationQuoteId): self
    {
        return new static([
            'applicationId' => $applicationQuoteId,
            'amount' => $loan->lender_submission_fields->requiredLoanAmount,
            'term' => static::term(data_get($loan, 'quoted_term_months')),
            'repaymentFrequency' => RepaymentFrequency::fromNodifi(data_get($loan, 'requested_payment_frequency')),
            'loanType' => LoanType::fromNodifi(data_get($loan, 'loan_type')),
            'brokerServiceFee' => data_get($loan, 'requested_broker_fee'),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'amount' => $this->amount->toInteger(),
            'brokerServiceFee' => $this->brokerServiceFee->toInteger(),
            'loanType' => (string) $this->loanType,
            'repaymentFrequency' => (string) $this->repaymentFrequency,
        ]);
    }
}
