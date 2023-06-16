<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Money3\Enum\IndustryType;
use App\Lenders\Integrations\Money3\Enum\Occupation;
use Spatie\DataTransferObject\DataTransferObject;

class Income extends DataTransferObject implements BuildsFromAttributes
{
    public ?IndustryType $industry;

    public ?Occupation $occupation;

    public static function fromAttribute(array $lender, array $parameters): self
    {
        return new static([
            'industry' => IndustryType::tryFrom($lender['industry'] ?? null),
            'occupation' => Occupation::tryFrom($lender['occupation'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'industry' => (string) $this->industry,
            'occupation' => (string) $this->occupation,
        ];
    }
}
