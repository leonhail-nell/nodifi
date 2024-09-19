<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\PaymentMode;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;

final class FinancialDetails extends DataTransferObject
{
    public float $interestRate;

    public string $loanTermInMonths;

    public Money $originationFee;

    public Frequency $paymentFrequency;

    public PaymentMode $paymentMode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'interestRate' => (float) $parameters['interestRate'],
            'originationFee' => Money::make($parameters['originationFee']),
            'paymentFrequency' => Frequency::from($parameters['paymentFrequency']),
            'paymentMode' => PaymentMode::arrears(),
        ]));
    }

    public static function fromModel(Loan $loan): self
    {
        return new self([
            'interestRate' => $loan->customer_discount_rate,
            'loanTermInMonths' => (string) $loan->lender_submission_fields->termMonths,
            'originationFee' => $loan->lender_submission_fields->brokerFee,
            'paymentFrequency' => Frequency::monthly(),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'interestRate',
            'originationFee',
        ]), [
            'originationFee' => $this->originationFee->toInteger(),
        ]);
    }
}
