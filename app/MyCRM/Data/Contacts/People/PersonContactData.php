<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\People;

use App\MyCRM\Data;
use App\MyCRM\Data\AddressData;
use App\MyCRM\Enums\Gender;

final class PersonContactData extends Data
{
    /**
     * @param  \App\MyCRM\Data\AddressData[]  $addresses
     */
    public function __construct(
        public string $firstName,
        public string $middleName,
        public string $lastName,
        public ?Gender $gender,
        public string $phoneNumber,
        public string $email,
        public array $addresses,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            firstName: $parameters['firstName'] ?? '',
            middleName: $parameters['middleName'] ?? '',
            lastName: $parameters['lastName'] ?? '',
            gender: Gender::tryFrom($parameters['gender'] ?? ''),
            phoneNumber: $parameters['phoneNumber'] ?? '',
            email: $parameters['email'] ?? '',
            addresses: array_map(AddressData::fromArray(...), $parameters['addresses'] ?? []),
        );
    }
}
