<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application as Models;
use Illuminate\Support\Str;
use Stringable;

class FullAddress extends Data implements Stringable
{
    public function __construct(
        public ?string $unitNumber = null,
        public ?string $streetNumber = null,
        public ?string $streetName = null,
        public ?string $streetType = null,
        public ?string $suburb = null,
        public ?string $state = null,
        public ?string $postcode = null,
        public ?string $country = null,
        public ?string $fullAddress = null,
    ) {}

    public static function fromAddressModel(Models\Address $address)
    {
        return new static(
            streetNumber: $address->street_number_raw,
            streetName: $address->street_name,
            streetType: $address->street_type,
            suburb: $address->suburb,
            state: $address->state,
            postcode: $address->postcode,
            country: $address->country,
            fullAddress: $address->complete,
        );
    }

    public static function fromArray(array $address): static
    {
        return new static(
            unitNumber: $address['unitNumber'] ?? null,
            streetNumber: $address['streetNumber'] ?? null,
            streetName: $address['streetName'] ?? null,
            streetType: $address['streetType'] ?? null,
            suburb: $address['suburb'] ?? null,
            state: $address['state'] ?? null,
            postcode: $address['postcode'] ?? null,
            country: $address['countryCode'] ?? null,
        );
    }

    public function __toString(): string
    {
        return Str::of(collect([
            collect([
                $this->unitNumber,
                $this->streetNumber,
                $this->streetName,
                $this->streetType,
            ])
                ->filter(fn ($str) => filled($str))
                ->implode(' '),
            $this->suburb,
            $this->state,
            $this->country,
            $this->postcode,
        ])
            ->filter(fn ($str) => filled($str))
            ->implode(', ')
        )->squish()->toString();
    }
}
