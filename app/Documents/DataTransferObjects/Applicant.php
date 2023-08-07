<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Models\Application\Person;

readonly class Applicant
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $email
    ) {
    }

    public static function fromPerson(Person $person)
    {
        return new static(
            name: $person->privacyDisclosure->name,
            phone: $person->privacyDisclosure->phone,
            email: $person->privacyDisclosure->email
        );
    }
}
