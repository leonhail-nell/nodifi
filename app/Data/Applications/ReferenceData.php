<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\Reference;
use Spatie\LaravelData\Data;

class ReferenceData extends Data
{
    public function __construct(
        public string $id,
        public string $relationship,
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
            $reference->relationship ?: '',
            $reference->name ?: '',
            $reference->business_name ?: '',
            $reference->address?->fullAddress() ?: '',
            $reference->phone ?: '',
            $reference->email ?: '',
        );
    }
}
