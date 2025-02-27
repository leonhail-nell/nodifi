<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Data\Data;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class AddressData extends Data
{
    public function __construct(
        public ?string $type,
        public ?Carbon $startDate,
        public string $street,
        public string $locality,
        public ?State $state,
        public string $postcode,
        public string $careOfText,
    ) {}

    public static function fromArray(array $array, string $prefix = 'ns7'): self
    {
        $unit = Arr::get($array, "{$prefix}:address.{$prefix}:address-line2") ?: Arr::get($array, "{$prefix}:address-line2", '');
        $street = Arr::get($array, "{$prefix}:address.{$prefix}:street") ?: Arr::get($array, "{$prefix}:street", '');

        return new self(
            type: Arr::get($array, "{$prefix}:address-type._attributes.description", ''),
            startDate: Carbon::make(Arr::get($array, "{$prefix}:start-date.{$prefix}:date")),
            street: filled($unit) ? sprintf('%s, %s', $unit, $street) : $street,
            locality: Arr::get($array, "{$prefix}:address.{$prefix}:locality") ?: Arr::get($array, "{$prefix}:locality", ''),
            state: State::tryFromNull(Arr::get($array, "{$prefix}:address.{$prefix}:state") ?: Arr::get($array, "{$prefix}:state")),
            postcode: Arr::get($array, "{$prefix}:address.{$prefix}:postcode") ?: Arr::get($array, "{$prefix}:postcode", ''),
            careOfText: Arr::get($array, "{$prefix}:care-of-text", ''),
        );
    }
}
