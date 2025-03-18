<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts;

use App\MyCRM\Data;

final class PersonData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $gender,
        public string $role,
        public string $email,
        public string $phone,
    ) {}

    /**
     * @param  array{'email': string, 'contactNumber': string, 'personId': int, 'fullName': string, 'gender': string, 'role': string}  $parameters
     */
    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['personId'],
            name: $parameters['fullName'],
            gender: $parameters['gender'],
            role: $parameters['role'],
            email: $parameters['email'],
            phone: $parameters['contactNumber'],
        );
    }
}
