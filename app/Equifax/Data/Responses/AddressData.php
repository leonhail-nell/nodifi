<?php

declare(strict_types=1);

namespace App\Equifax\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CountryCode;
use App\Equifax\Enums\State;
use App\Equifax\Enums\StreetType;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class AddressData extends Data
{
    public function __construct(
        public AddressType $addressType,
        public string $unitNumber,
        public string $streetNumber,
        public string $streetName,
        public ?string $streetType,
        public string $suburb,
        public ?State $state,
        public string $postcode,
        public CountryCode $countryCode,
        public string $fullAddress,
    ) {}

    public static function fromArray(array $array): self
    {
        $unitNumber = $array['unitNumber'] ?? '';
        $streetNumber = $array['streetNumber'] ?? '';
        $streetName = $array['streetName'] ?? '';
        $streetType = StreetType::tryFrom($array['streetType'] ?? '');
        $suburb = $array['suburb'] ?? '';
        $postcode = $array['postcode'] ?? '';

        return new self(
            addressType: AddressType::tryFrom($array['addressType'] ?? '') ?: AddressType::Current,
            unitNumber: $unitNumber,
            streetNumber: $streetNumber,
            streetName: $streetName,
            streetType: $streetType?->name,
            suburb: $suburb,
            state: State::tryFrom($array['state'] ?? ''),
            postcode: $postcode,
            countryCode: CountryCode::tryFrom($array['countryCode'] ?? '') ?: CountryCode::Australia,
            fullAddress: Str::of("{$unitNumber} {$streetNumber} {$streetName} {$streetType?->name}")
                ->squish()
                ->whenNotEmpty(fn (Stringable $address): Stringable => $address->append(', '))
                ->append("{$suburb} {$postcode}")
                ->squish()
                ->toString(),
        );
    }
}
