<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\Address;
use Spatie\LaravelData\Data;

class AddressData extends Data
{
    public function __construct(
        public string $streetNumber,
        public string $streetName,
        public string $streetType,
        public string $suburb,
        public string $state,
        public string $postcode,
        public string $country,
    ) {
    }

    public static function fromAddress(Address $address): AddressData
    {
        return new self(
            $address->street_number ?: '',
            $address->street_name ?: '',
            $address->street_type ?: '',
            $address->suburb ?: '',
            $address->state ?: '',
            $address->postcode ?: '',
            $address->country ?: '',
        );
    }
}
