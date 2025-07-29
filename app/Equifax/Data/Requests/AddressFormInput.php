<?php

declare(strict_types=1);

namespace App\Equifax\Data\Requests;

use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\FormRequest\CountryCodeType;
use App\Equifax\Enums\State;
use App\Equifax\Enums\StreetType;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use App\Models\Application\Address;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Str;

final readonly class AddressFormInput implements Arrayable
{
    public function __construct(
        public ?string $unitNumber,
        public ?string $streetNumber,
        public ?string $streetName,
        public ?StreetType $streetType,
        public ?string $suburb,
        public ?State $state,
        public ?string $postcode,
        public CountryCodeType $countryCode,
        public AddressType $addressType,
    ) {}

    public static function fromAddress(Address $address, bool $isPrevious = false): self
    {
        $state = Str::replace(' ', '', $address->state ?: '');

        return new self(
            unitNumber: $address->unit_number,
            streetNumber: $address->street_number,
            streetName: $address->street_name,
            streetType: StreetType::tryFromName($address->street_type ?: '') ?: StreetType::Street,
            suburb: $address->suburb,
            state: State::tryFromName($state) ?: State::tryFrom($state),
            postcode: $address->postcode,
            countryCode: CountryCodeType::Australia,
            addressType: $isPrevious ? AddressType::Previous : AddressType::Current,
        );
    }

    public static function fromEquifaxApplyFormRequest(EquifaxApplyFormRequest $request, string $prefix = 'currentAddress.'): self
    {
        return new self(
            unitNumber: $request->input("{$prefix}unitNumber"),
            streetNumber: $request->input("{$prefix}streetNumber"),
            streetName: $request->input("{$prefix}streetName"),
            streetType: $request->enum("{$prefix}streetType", StreetType::class),
            suburb: $request->input("{$prefix}suburb"),
            state: $request->enum("{$prefix}state", State::class),
            postcode: $request->input("{$prefix}postcode"),
            countryCode: $request->enum("{$prefix}countryCode", CountryCodeType::class) ?: CountryCodeType::Australia,
            addressType: $request->enum("{$prefix}type", AddressType::class) ?: AddressType::Current,
        );
    }

    public function toArray(): array
    {
        return [
            'streetNumber' => $this->streetNumber,
            'streetName' => $this->streetName,
            'streetType' => $this->streetType?->value,
            'suburb' => $this->suburb,
            'postcode' => $this->postcode,
            'state' => $this->state?->value,
            'unitNumber' => $this->unitNumber,
            'countryCode' => $this->countryCode->value,
            'type' => $this->addressType->value,
        ];
    }

    public function isValid(): bool
    {
        return filled($this->streetName)
            && filled($this->streetType)
            && filled($this->state);
    }
}
