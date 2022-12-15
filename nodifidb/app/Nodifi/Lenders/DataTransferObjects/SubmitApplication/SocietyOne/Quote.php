<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Frequency;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\LoanType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOneSubmitApplicationRequest;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class Quote extends SocietyOneSubmitApplicationRequest
{
    public Money $amount;

    public string $applicationId;

    public Money $brokerServiceFee;

    public LoanType $loanType;

    public Frequency $repaymentFrequency;

    public int $term;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make(Arr::get($parameters, 'amount')),
            'brokerServiceFee' => Money::make(Arr::get($parameters, 'brokerServiceFee')),
            'loanType' => LoanType::from(Arr::get($parameters, 'loanType')),
            'repaymentFrequency' => Frequency::from(Arr::get($parameters, 'repaymentFrequency')),
        ]));
    }

    public static function fromModel(Loan $loan, string $applicationQuoteId): self
    {
        return new static([
            'applicationId' => $applicationQuoteId,
            'amount' => data_get($loan, 'requested_required_loan_amount'),
            'term' => static::term(data_get($loan, 'quoted_term_months')),
            'repaymentFrequency' => Frequency::fromNodifi(data_get($loan, 'requested_payment_frequency')),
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
