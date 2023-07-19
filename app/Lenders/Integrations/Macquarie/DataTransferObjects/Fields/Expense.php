<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Macquarie\Enum\HouseholdReason;
use Spatie\DataTransferObject\DataTransferObject;

class Expense extends DataTransferObject implements BuildsFromAttributes
{
    public ?HouseholdReason $householdReason;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'householdReason' => HouseholdReason::tryFrom($lender['householdReason'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'household_reason' => (string) $this->householdReason,
        ];
    }
}
