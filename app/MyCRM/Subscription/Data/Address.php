<?php

declare(strict_types=1);

namespace App\MyCRM\Subscription\Data;

final readonly class Address
{
    public function __construct(
        public ?string $streetNumber = null,
        public ?string $streetName = null,
        public ?string $streetType = null,
        public ?string $suburb = null,
        public ?string $state = null,
        public ?string $postCode = null,
        public ?string $streetAddress = null,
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
            streetAddress: $address['streetAddress'],
        );
    }

    public function addressLine1(): string
    {
        return implode(' ', array_filter([$this->streetNumber, $this->streetName, $this->streetType]));
    }

    public function __toString(): string
    {
        return implode(' ', array_filter((array) $this));
    }
}
