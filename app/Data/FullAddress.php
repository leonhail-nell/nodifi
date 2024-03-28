<?php

declare(strict_types=1);

namespace App\Data;

use App\Equifax\Requests\EquifaxApplyFormRequest;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use App\Models\Application as Models;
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
    ) {
    }

    public static function fromAddressModel(Models\Address $address)
    {
        return new static(
            streetNumber: $address->street_number,
            streetName: $address->street_name,
            streetType: $address->street_type,
            suburb: $address->suburb,
            state: $address->state,
            postcode: $address->postcode,
            country: $address->country,
        );
    }

    public static function fromFormRequest(ScoreSeekerFormRequest|EquifaxApplyFormRequest $request)
    {
        return new static(
            unitNumber: $request->input('currentAddress.unitNumber'),
            streetNumber: $request->input('currentAddress.streetNumber'),
            streetName: $request->input('currentAddress.streetName'),
            streetType: $request->input('currentAddress.streetType'),
            suburb: $request->input('currentAddress.suburb'),
            state: $request->input('currentAddress.state'),
            postcode: $request->input('currentAddress.postcode'),
            country: $request->input('currentAddress.countryCode'),
        );
    }

    public function __toString(): string
    {
        return Str::of(collect([
            collect([
                $this->unitNumber,
                $this->streetNumber,
                $this->streetName,
                $this->streetType,
            ])
                ->filter(fn ($str) => filled($str))
                ->implode(' '),
            $this->suburb,
            $this->state,
            $this->country,
            $this->postcode,
        ])
            ->filter(fn ($str) => filled($str))
            ->implode(', ')
        )->squish()->toString();
    }
}
