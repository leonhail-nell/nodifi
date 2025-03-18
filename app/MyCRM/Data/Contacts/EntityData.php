<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts;

use App\MyCRM\Data;

final class EntityData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public string $phone,
    ) {}

    /**
     * @param  array{'email': string|null, 'contactNumber': string|null, 'entityId': int, 'entityName': string|null}  $parameters
     */
    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['entityId'],
            name: (string) ($parameters['entityName'] ?? ''),
            email: (string) ($parameters['email'] ?? ''),
            phone: (string) ($parameters['contactNumber'] ?? ''),
        );
    }
}
