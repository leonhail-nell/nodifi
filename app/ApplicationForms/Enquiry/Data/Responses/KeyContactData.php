<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class KeyContactData extends Data
{
    public function __construct(
        public string $id,
        public PersonalDetailsData $personalDetails,
        public string $commercialRole,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            $person->id,
            PersonalDetailsData::tryFrom($person),
            $person->commercial_role ?: '',
        );
    }
}
