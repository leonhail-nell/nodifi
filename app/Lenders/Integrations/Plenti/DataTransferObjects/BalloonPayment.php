<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\Enum\BalloonPaymentCustomerReason;
use App\Lenders\Integrations\Plenti\Enum\BalloonPaymentMethod;
use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Brick\Math\RoundingMode;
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
            'balloonPaymentAmount' => $loan->lender_submission_fields->balloon,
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
            'customerPaidMethodWhenLoanDue' => (string) $this->customerPaidMethodWhenLoanDue,
        ]);
    }

    private static function balloonPaymentPercentage(Loan $loan): int
    {
        $loanTerm = min($loan->lender_submission_fields->termMonths, 60);

        $percentage = $loan->lender_submission_fields->balloon
            ->multipliedBy(100)
            ->dividedBy(
                $loan->lender_submission_fields->requiredLoanAmount->toInteger(),
                RoundingMode::DOWN
            )
            ->toDecimal();

        if ($loan->lender_submission_fields->balloon->isEqualTo(Money::make(0))) {
            return 35;
        }

        if ($loanTerm === 36 && $percentage <= 50) {
            return 50;
        }

        return 35;
    }
}
