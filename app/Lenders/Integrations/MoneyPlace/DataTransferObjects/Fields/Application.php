<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use Spatie\DataTransferObject\DataTransferObject;

class Application extends DataTransferObject implements BuildsFromAttributes
{
    public ?string $bankStatementsDocId;

    public ?string $estimateId;

    public static function fromAttribute(array $lender, array $parameters): self
    {
        return new static([
            'bankStatementsDocId' => $lender['bankStatementsDocId'] ?? null,
            'estimateId' => $lender['estimateId'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'bank-statements-doc-id' => $this->bankStatementsDocId,
            'estimate-id' => $this->estimateId,
        ];
    }
}
