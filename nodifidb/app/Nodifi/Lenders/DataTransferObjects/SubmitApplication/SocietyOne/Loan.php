<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Models\Application\Loan as LoanModel;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Frequency;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Purpose;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOneSubmitApplicationRequest;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class Loan extends SocietyOneSubmitApplicationRequest
{
    public Money $amount;

    public Money $brokerServiceFee;

    public Purpose $purpose;

    public Frequency $repaymentFrequency;

    public int $term;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make(Arr::get($parameters, 'amount')),
            'brokerServiceFee' => Money::make(Arr::get($parameters, 'brokerServiceFee')),
            'purpose' => Purpose::from(Arr::get($parameters, 'purpose')),
            'repaymentFrequency' => Frequency::from(Arr::get($parameters, 'repaymentFrequency')),
        ]));
    }

    public static function fromModel(LoanModel $loan): self
    {
        return new static([
            'amount' => $loan->lender_submission_fields->requiredLoanAmount->toDecimal(),
            'purpose' => Purpose::fromNodifi($loan->personal_loan_reason),
            'term' => static::term($loan->lender_submission_fields->termMonths),
            'repaymentFrequency' => Frequency::fromNodifi($loan->lender_submission_fields->paymentFrequency),
            'brokerServiceFee' => min($loan->lender_submission_fields->brokerFee->toDecimal(), 990),
        ]);
    }

    public static function rules(): array
    {
        return [
            'term' => [
                Rule::in([2, 3, 5, 7]),
            ],
            'brokerServiceFee' => [
                function ($attribute, Money $value, $fail) {
                    if ($value->greaterThan(Money::make(990))) {
                        $fail('brokerServiceFee must not exceed $990.');
                    }
                },
            ],
        ];
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'amount' => $this->amount->toInteger(),
            'brokerServiceFee' => $this->brokerServiceFee->toInteger(),
            'purpose' => (string) $this->purpose,
            'repaymentFrequency' => (string) $this->repaymentFrequency,
        ]);
    }
}
