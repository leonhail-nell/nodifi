<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application as Models;
use App\Nodifi\Enum\Values\Country;

class Address extends Data
{
    public function __construct(
        public string $line1,
        public string $suburb,
        public string $state,
        public string $country,
        public string $postcode,
    ) {
        if (blank($this->country)) {
            $this->country = (string) Country::australia()->value;
        }
    }

    public static function fromAddress(?Models\Address $address = null): ?self
    {
        if (! $address) {
            return null;
        }

        return new static(
            line1: $address->address_line1,
            suburb: $address->suburb,
            state: $address->state,
            country: $address->country,
            postcode: $address->postcode
        );
    }
}
