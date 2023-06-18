<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use Spatie\DataTransferObject\DataTransferObject;

class Occupancy extends DataTransferObject implements BuildsFromAttributes
{
    public ?int $numberOfIndividualOnLease;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'numberOfIndividualOnLease' => $lender['numberOfIndividualOnLease'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'numberOfIndividualOnLease' => $this->numberOfIndividualOnLease,
        ];
    }
}
