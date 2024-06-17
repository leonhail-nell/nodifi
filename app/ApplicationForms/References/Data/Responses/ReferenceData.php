<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Values\Relationship;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferenceData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $kind,
        public ?AddressData $address,
        public string $email,
        public string $name,
        public string $businessName,
        public string $phone,
        public ?Relationship $relationship,
    ) {
    }

    public static function fromReference(Reference $reference): self
    {
        return new static(
            id: $reference->id,
            kind: KindData::tryFrom($reference->kind),
            address: AddressData::tryFrom($reference->address),
            email: $reference->email ?: '',
            name: $reference->name ?: '',
            businessName: $reference->business_name ?: '',
            phone: $reference->phone ?: '',
            relationship: Relationship::tryFrom($reference->relationship),
        );
    }
}
