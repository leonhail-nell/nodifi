<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Person;

class PersonData extends Data
{
    public function __construct(
        public string $id,
        public KindData $kind,
        public string $name,
        public string $phone,
        public string $email,
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            id: $person->id,
            kind: KindData::from($person->kind),
            name: $person->name ?: "Person $person->id",
            phone: $person->mobile_phone ?: $person->other_phone ?: '',
            email: $person->email ?: ''
        );
    }
}
