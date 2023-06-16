<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Money3\Enum\LoanType;
use Spatie\DataTransferObject\DataTransferObject;

class Loan extends DataTransferObject implements BuildsFromAttributes
{
    public ?LoanType $loanType;

    public static function fromAttribute(array $lender, array $parameters): self
    {
        return new static([
            'loanType' => LoanType::tryFrom($lender['loanType'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'loanType' => (string) $this->loanType,
        ];
    }
}
