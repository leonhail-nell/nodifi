<?php

declare(strict_types=1);

namespace App\Google\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AutocompleteAddress extends Data
{
    public function __construct(
        public string $id,
        public ?string $unitNumber,
        public ?string $streetNumber,
        public ?string $streetName,
        public ?string $streetType,
        public ?string $suburb,
        public ?string $state,
        public ?string $postcode,
        public ?string $country,
        public ?string $countryCode,
        public ?string $fullAddress,
    ) {}

    public static function fromPlace(Place $place): self
    {
        return new self(
            id: $place->id,
            unitNumber: $place->component('subpremise')?->longText,
            streetNumber: $place->streetNumber(),
            streetName: $place->streetName(),
            streetType: $place->streetType(),
            suburb: $place->suburb(),
            state: $place->component('administrative_area_level_1')?->longText,
            postcode: $place->component('postal_code')?->longText,
            country: $place->component('country')?->longText,
            countryCode: $place->component('country')?->shortText,
            fullAddress: $place->formattedAddress,
        );
    }
}
