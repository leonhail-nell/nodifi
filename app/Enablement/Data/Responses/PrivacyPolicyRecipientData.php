<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PrivacyPolicyRecipientData extends Data
{
    public function __construct(
        public string $name,
        public ?string $firstName,
        public ?string $lastName,
        public ?string $email,
        public ?string $mobile,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            name: $person->name,
            firstName: $person->first_name,
            lastName: $person->last_name,
            email: $person->email,
            mobile: $person->mobile_phone,
        );
    }
}
