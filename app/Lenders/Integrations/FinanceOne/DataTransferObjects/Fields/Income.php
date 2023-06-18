<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\FinanceOne\Enum\EntityType;
use Spatie\DataTransferObject\DataTransferObject;

class Income extends DataTransferObject implements BuildsFromAttributes
{
    public ?EntityType $entityType;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'entityType' => EntityType::tryFrom($lender['entityType'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'entityType' => (string) $this->entityType,
        ];
    }
}
