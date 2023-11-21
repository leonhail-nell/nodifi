<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;

readonly class Applicant
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $email,
        public ?string $address = '',
    ) {
    }

    public static function fromPerson(Person $person): self
    {
        return new static(
            name: $person->name(),
            phone: $person->mobile_phone ?: $person->other_phone,
            email: $person->email,
            address: $person->current_address?->complete,
        );
    }

    public static function fromPrivacyDisclosure(PrivacyDisclosure $privacyDisclosure): self
    {
        return new static(
            name: $privacyDisclosure->name,
            phone: $privacyDisclosure->phone,
            email: $privacyDisclosure->email,
        );
    }
}
