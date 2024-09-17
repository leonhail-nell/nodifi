<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Data\Data;
use App\Enums\Purchases\VendorType;
use App\Models\Application\Purchase;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class SecurityFormVendorData extends Data
{
    public function __construct(
        public bool $isVendorFound,
        public ?VendorType $type,
        public string $business,
        public string $name,
        public string $contactName,
        public string $phone,
        public string $email,
        public ?AddressData $address,
    ) {}

    public static function fromPurchase(Purchase $purchase): static
    {
        return new self(
            isVendorFound: $purchase->isVendorKnown(),
            type: VendorType::tryFromNull($purchase->vendor_type),
            business: $purchase->vendor_business ?: '',
            name: $purchase->vendor_name ?: '',
            contactName: $purchase->vendor_contact_name,
            phone: $purchase->vendor_phone ?: '',
            email: $purchase->vendor_email ?: '',
            address: filled($purchase->address)
                ? AddressData::fromAddress($purchase->address)
                : null
        );
    }
}
