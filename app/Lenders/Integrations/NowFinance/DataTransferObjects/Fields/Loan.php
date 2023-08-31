<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\NowFinance\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

class Loan extends DataTransferObject implements BuildsFromAttributes
{
    public ?Money $additionalLoanAmount;

    public ?string $additionalLoanPurpose;

    public ?string $additionalDescription;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'additionalLoanAmount' => Money::make($lender['additionalLoanAmount'] ?? null),
            'additionalLoanPurpose' => $lender['additionalLoanPurpose'] ?? null,
            'additionalDescription' => $lender['additionalDescription'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'additionalLoanAmount' => $this->additionalLoanAmount,
            'additionalLoanPurpose' => (string) $this->additionalLoanPurpose,
            'additionalDescription' => (string) $this->additionalDescription,
        ];
    }
}
