<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\ApplicationForms\References\Requests\UpdateReferenceRequest;
use App\Data\Data;
use App\Models\Application\Address;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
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
        public string $full,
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
            $address->fullAddress() ?: ''
        );
    }

    public static function fromUpdateReferenceRequest(UpdateReferenceRequest $request): AddressData
    {
        return new self(
            $request->input('address.streetNumber') ?: '',
            $request->input('address.streetName') ?: '',
            $request->input('address.streetType') ?: '',
            $request->input('address.suburb') ?: '',
            $request->input('address.state') ?: '',
            $request->input('address.postcode') ?: '',
            $request->input('address.country') ?: '',
            ''
        );
    }
}
