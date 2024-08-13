<?php

declare(strict_types=1);

namespace App\MyCRM\Subscription\Data;

final readonly class Address
{
    public function __construct(
        public ?string $streetNumber,
        public ?string $streetName,
        public ?string $streetType,
        public ?string $suburb,
        public ?string $state,
        public ?string $postCode,
    ) {}

    /**
     * @param  array<string, string>  $address
     */
    public static function fromArray(array $address): Address
    {
        return new self(
            streetNumber: $address['streetNumber'],
            streetName: $address['streetName'],
            streetType: $address['streetType'],
            suburb: $address['suburb'],
            state: $address['state'],
            postCode: $address['postCode'],
        );
    }

    public function __toString(): string
    {
        return implode(' ', array_filter((array) $this));
    }
}
