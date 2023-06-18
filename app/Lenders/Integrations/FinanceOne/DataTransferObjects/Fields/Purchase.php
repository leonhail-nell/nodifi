<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\FinanceOne\Enum\WaterCraftType;
use Spatie\DataTransferObject\DataTransferObject;

class Purchase extends DataTransferObject implements BuildsFromAttributes
{
    public ?WaterCraftType $watercraftType;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'watercraftType' => WaterCraftType::tryFrom($lender['watercraftType'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'watercraftType' => (string) $this->watercraftType,
        ];
    }
}
