<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use Spatie\DataTransferObject\DataTransferObject;

class Purchase extends DataTransferObject implements BuildsFromAttributes
{
    public ?string $assetSellerCompany;

    public ?string $assetSellerEmail;

    public static function fromAttribute(array $lender, array $parameters): self
    {
        return new static([
            'assetSellerCompany' => $lender['assetSellerCompany'] ?? null,
            'assetSellerEmail' => $lender['assetSellerEmail'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'asset-seller-company' => $this->assetSellerCompany,
            'asset-seller-email' => $this->assetSellerEmail,
        ];
    }
}
