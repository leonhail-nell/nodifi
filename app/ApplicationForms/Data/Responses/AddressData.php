<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Responses;

use App\Data\Data;
use App\Models\Application\Address;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AddressData extends Data
{
    public function __construct(
        public ?string $id,
        public string $streetNumber,
        public string $streetName,
        public string $streetType,
        public string $suburb,
        public string $postcode,
        public ?State $state,
        public ?Country $country,
        public string $fullAddress,
        public string $addressLine1,
        public string $addressLine2,
    ) {}

    public static function fromAddress(Address $address): self
    {
        return new static(
            id: $address->id,
            streetNumber: $address->street_number_raw ?: '',
            streetName: $address->street_name ?: '',
            streetType: $address->street_type ?: '',
            suburb: $address->suburb ?: '',
            postcode: $address->postcode ?: '',
            state: State::tryFrom($address->state),
            country: Country::tryFrom($address->country),
            fullAddress: $address->fullAddress(),
            addressLine1: $address->address_line_1,
            addressLine2: $address->address_line_2,
        );
    }
}
