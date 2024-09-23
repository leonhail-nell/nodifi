<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Purchase;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class SecurityFormData extends Data
{
    public function __construct(
        public string $id,
        public ?string $kind,
        public ?string $parentKindId,
        public SecurityFormVendorData $vendorDetails,
        public SecurityFormPurchaseData $securityDetails,
        public SecurityFormPriceData $priceDetails,
        public SecurityFormAdditionalData $additionalDetails,
    ) {}

    public static function fromPurchase(Purchase $purchase): self
    {
        return new self(
            id: $purchase->id,
            kind: $purchase->kind_id,
            parentKindId: $purchase->kind?->parent_kind_id ?: '',
            vendorDetails: SecurityFormVendorData::fromPurchase($purchase),
            securityDetails: SecurityFormPurchaseData::fromPurchase($purchase),
            priceDetails: SecurityFormPriceData::fromPurchase($purchase),
            additionalDetails: SecurityFormAdditionalData::fromPurchase($purchase),
        );
    }
}
