<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class RecipientData extends Data
{
    public function __construct(
        public string $id,
        public ?string $name,
        public string $mobilePhone,
    ) {
    }

    public static function fromPerson(Person $recipient): self
    {
        return new self(
            id: $recipient->id,
            name: $recipient->name,
            mobilePhone: $recipient->mobile_phone,
        );
    }
}
