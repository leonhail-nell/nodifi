<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Macquarie\Enum\TrustType;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Spatie\DataTransferObject\DataTransferObject;

class Business extends DataTransferObject implements BuildsFromAttributes
{
    public ?YesNo $isProprietaryCompany;

    public ?TrustType $organisationType;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'isProprietaryCompany' => YesNo::tryFrom($lender['isProprietaryCompany'] ?? null),
            'organisationType' => TrustType::tryFrom($lender['organisationType'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'isProprietaryCompany' => (string) $this->isProprietaryCompany,
            'organisationType' => (string) $this->organisationType,
        ];
    }
}
