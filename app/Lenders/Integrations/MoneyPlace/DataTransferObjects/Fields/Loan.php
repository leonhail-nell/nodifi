<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use Spatie\DataTransferObject\DataTransferObject;

class Loan extends DataTransferObject implements BuildsFromAttributes
{
    public ?Purpose $purpose;

    public ?int $term;

    public static function fromAttribute(array $lender, array $parameters): self
    {
        return new static([
            'purpose' => Purpose::tryFrom($lender['purpose'] ?? null),
            'term' => $lender['term'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'purpose' => (string) $this->purpose,
            'term' => $this->term,
        ];
    }
}
