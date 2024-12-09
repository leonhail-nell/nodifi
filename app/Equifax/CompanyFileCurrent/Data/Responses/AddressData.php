<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Data\Responses;

use App\Equifax\Data\EquifaxResponseData;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;

class AddressData extends EquifaxResponseData
{
    public function __construct(
        public ?string $type,
        public ?string $startDate,
        public string $street,
        public string $locality,
        public State $state,
        public string $postcode,
    ) {}

    public static function fromArray(array $array): ?self
    {
        if (blank($array)) {
            return null;
        }

        return new self(
            type: Arr::get($array, 'ns7:address-type._attributes.description'),
            startDate: Arr::get($array, 'ns7:start-date.ns7:date'),
            street: Arr::get($array, 'ns7:address.ns7:street', ''),
            locality: Arr::get($array, 'ns7:address.ns7:locality', ''),
            state: State::from(Arr::get($array, 'ns7:address.ns7:state')),
            postcode: Arr::get($array, 'ns7:address.ns7:postcode'),
        );
    }
}
