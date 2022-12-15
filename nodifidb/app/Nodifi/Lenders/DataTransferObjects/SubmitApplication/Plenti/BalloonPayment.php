<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Loan;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
use App\Nodifi\Lenders\Enum\Plenti\BalloonPaymentCustomerReason;
use App\Nodifi\Lenders\Enum\Plenti\BalloonPaymentMethod;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class BalloonPayment extends PlentiSubmitApplicationRequest
{
    public Money $balloonPaymentAmount;

    public int $balloonPaymentPercentage;

    public ?BalloonPaymentMethod $customerPaidMethodWhenLoanDue;

    public BalloonPaymentCustomerReason $customerReason;

    public ?string $customerReasonExplanation;

    public bool $enableBalloonPayment = true;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'balloonPaymentAmount' => Money::make(Arr::get($parameters, 'balloonPaymentAmount')),
            'customerReason' => BalloonPaymentCustomerReason::from(Arr::get($parameters, 'customerReason')),
            'customerPaidMethodWhenLoanDue' => BalloonPaymentMethod::tryFrom(Arr::get($parameters, 'customerPaidMethodWhenLoanDue')),
        ]));
    }

    public static function fromModel(Loan $loan): self
    {
        return new static([
            'balloonPaymentAmount' => bcmul((string) $loan->quoted_balloon, '1', 0),
            'balloonPaymentPercentage' => static::balloonPaymentPercentage($loan),
            'customerReason' => BalloonPaymentCustomerReason::fromLoan($loan),
            'customerReasonExplanation' => $loan->lender_plenti_customer_reason_explanation,
            'customerPaidMethodWhenLoanDue' => BalloonPaymentMethod::fromLoan($loan),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'balloonPaymentAmount' => (string) $this->balloonPaymentAmount->toInteger(),
            'customerReason' => (string) $this->customerReason,
            'customerReasonExplanation' => (string) $this->customerReasonExplanation,
            'customerPaidMethodWhenLoanDue' => $this->customerPaidMethodWhenLoanDue->value ?? '',
        ]);
    }

    private static function balloonPaymentPercentage(Loan $loan): int
    {
        $balloon = $loan->quoted_balloon ?: 0;
        $loanAmount = $loan->requested_required_loan_amount ?: 0;
        $loanTerm = min($loan->quoted_term_months ?: 0, 60);

        if ($balloon === 0) {
            return 35;
        }

        $percentage = bcmul(bcdiv((string) $balloon, (string) $loanAmount, 3), '100', 2);
        if ($loanTerm === 36 && ($percentage <= 50)) {
            return 50;
        }

        return 35;
    }
}
