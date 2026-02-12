<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application as Models;
use App\Nodifi\Enum\Values\Country;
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
    ) {
        $this->country ??= (string) Country::australia()->value;
    }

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

    /**
     * @return array{unit_number: ?string, street_number: ?string, street_name: ?string, street_type: ?string, suburb: ?string, state: ?string, postcode: ?string, country: ?string}
     */
    public function toArray(): array
    {
        return [
            'unit_number' => $this->unitNumber,
            'street_number' => $this->streetNumber,
            'street_name' => $this->streetName,
            'street_type' => $this->streetType,
            'suburb' => $this->suburb,
            'state' => $this->state,
            'postcode' => $this->postcode,
            'country' => $this->country,
        ];
    }

    public function __toString(): string
    {
        return Str::of(collect([
            collect([
                $this->unitNumber,
                $this->streetNumber,
                $this->streetName,
                $this->streetType,
            ])->filter(filled(...))->implode(' '),
            $this->suburb,
            $this->state,
            $this->postcode,
            // Given the default country is Australia, we can skip it in full display.
            Country::tryFromNull($this->country)?->isAustralia() ? '' : $this->country,
        ])->filter(filled(...))->implode(', '))
            ->squish()
            ->toString();
    }
}
