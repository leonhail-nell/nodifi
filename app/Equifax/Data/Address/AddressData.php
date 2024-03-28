<?php

declare(strict_types=1);

namespace App\Equifax\Data\Address;

use App\Data\Data;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CountryCode;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\Hidden;

class AddressData extends Data
{
    public function __construct(
        #[Hidden]
        public AddressType $type,
        public ?string $unitNumber,
        public string $streetNumber,
        public string $streetName,
        public string $streetType,
        public string $suburb,
        public string $state,
        public string $postcode,
        public CountryCode $countryCode,
    ) {
    }

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['countryCode'] = CountryCodeType::from($properties['countryCode'])->toCode();

        return $properties;
    }

    public function with(): array
    {
        return [
            '_attributes' => ['type' => $this->type->value],
        ];
    }
}
