<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\FinanceOne\Enum\ProductType;
use Spatie\DataTransferObject\DataTransferObject;

class Loan extends DataTransferObject implements BuildsFromAttributes
{
    public ?ProductType $productType;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'productType' => ProductType::tryFrom($lender['productType'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'productType' => (string) $this->productType,
        ];
    }
}
