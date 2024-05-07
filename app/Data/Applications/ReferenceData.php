<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Values\Relationship;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferenceData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $kind,
        public ?Relationship $relationship,
        public string $name,
        public string $businessName,
        public string $address,
        public string $phone,
        public string $email,
    ) {
    }

    public static function fromReference(Reference $reference): ReferenceData
    {
        return new self(
            $reference->id,
            KindData::tryFrom($reference->kind) ?: null,
            Relationship::tryFrom($reference->relationship ?: ''),
            $reference->name ?: '',
            $reference->business_name ?: '',
            $reference->address?->fullAddress() ?: '',
            $reference->phone ?: '',
            $reference->email ?: '',
        );
    }
}
