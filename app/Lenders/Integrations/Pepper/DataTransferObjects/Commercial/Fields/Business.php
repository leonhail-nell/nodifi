<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use Spatie\DataTransferObject\DataTransferObject;

class Business extends DataTransferObject implements BuildsFromAttributes
{
    public ?IndustryType $industry;

    public ?string $mainBusinessActivity;

    public ?IndustryType $previousIndustry;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'industry' => IndustryType::tryFrom($lender['industry'] ?? null),
            'mainBusinessActivity' => $parameters['nature_of_business'] ?? null,
            'previousIndustry' => IndustryType::tryFrom($lender['previousIndustry'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), only: [
            'industry',
            'previousIndustry',
        ]);
    }
}
