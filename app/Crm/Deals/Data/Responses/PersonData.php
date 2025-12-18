<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PersonData extends Data
{
    public function __construct(
        public readonly ApplicantType $applicantType,
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $phone,
        public readonly ?string $email,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            applicantType: ApplicantType::person(),
            id: $person->id,
            name: $person->display_name,
            phone: filled($person->mobile_phone)
                ? AustralianPhoneNumber::make($person->mobile_phone)->value()
                : null,
            email: $person->email,
        );
    }
}
