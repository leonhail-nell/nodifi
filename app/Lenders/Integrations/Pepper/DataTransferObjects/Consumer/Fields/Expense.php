<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

class Expense extends DataTransferObject implements BuildsFromAttributes
{
    public ?Money $privateSchoolFees;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'privateSchoolFees' => Money::make($lender['privateSchoolFees'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'privateSchoolFees' => $this->privateSchoolFees->toFloat(),
        ];
    }
}
