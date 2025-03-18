<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

use App\MyCRM\Data;
use App\MyCRM\Enums\AddressType;

final class AddressData extends Data
{
    public function __construct(
        public string $streetNumber,
        public string $streetName,
        public string $streetType,
        public string $subLocality,
        public string $stateShortName,
        public string $postalCode,
        public ?AddressType $addressType,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            streetNumber: $parameters['streetNumber'] ?? '',
            streetName: $parameters['streetName'] ?? '',
            streetType: $parameters['streetType'] ?? '',
            subLocality: $parameters['subLocality'] ?? '',
            stateShortName: $parameters['stateShortName'] ?? '',
            postalCode: $parameters['postalCode'] ?? '',
            addressType: AddressType::tryFrom($parameters['addressType'] ?? ''),
        );
    }
}
