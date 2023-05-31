<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\MoneyPlace\Enum\CreditCardPayment;
use App\Lenders\Integrations\MoneyPlace\Enum\PersonalLoanPayment;
use Spatie\DataTransferObject\DataTransferObject;

class Liability extends DataTransferObject implements BuildsFromAttributes
{
    public ?bool $close;

    public ?CreditCardPayment $creditCardPayments;

    public ?int $newLimit;

    public ?PersonalLoanPayment $personalLoanPayments;

    public ?bool $reduce;

    public static function fromAttribute(array $lender, array $parameters): self
    {
        return new static([
            'close' => $lender['close'] ?? null,
            'creditCardPayments' => CreditCardPayment::tryFrom($lender['creditCardPayments'] ?? null),
            'newLimit' => $lender['newLimit'] ?? null,
            'personalLoanPayments' => PersonalLoanPayment::tryFrom($lender['personalLoanPayments'] ?? null),
            'reduce' => $lender['reduce'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'covid-wfh' => $this->close,
            'credit-card-payments' => (string) $this->creditCardPayments,
            'new-limit' => $this->newLimit,
            'reduce' => $this->reduce,
            'personal-loan-payments' => (string) $this->personalLoanPayments,
        ];
    }
}
