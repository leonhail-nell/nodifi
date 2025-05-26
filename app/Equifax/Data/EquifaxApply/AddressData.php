<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CountryCode;
use App\Equifax\Enums\State;
use App\Equifax\Enums\StreetType;
use Illuminate\Contracts\Support\Arrayable;

final readonly class AddressData implements Arrayable
{
    public function __construct(
        public ?string $unitNumber,
        public ?string $streetNumber,
        public string $streetName,
        public ?StreetType $streetType,
        public string $suburb,
        public ?State $state,
        public ?string $postcode,
        public bool $isCurrent,
    ) {}

    public static function fromArray(array $array, bool $isCurrentAddress = false): self
    {
        return new self(
            unitNumber: $array['unitNumber'] ?? null,
            streetNumber: $array['streetNumber'] ?? null,
            streetName: $array['streetName'] ?? '',
            streetType: StreetType::tryFrom($array['streetType'] ?? ''),
            suburb: $array['suburb'] ?? '',
            state: State::tryFromNull($array['state']),
            postcode: $array['postcode'] ?? null,
            isCurrent: $isCurrentAddress,
        );
    }

    public function toArray(): array
    {
        return [
            'ved:unit-number' => $this->unitNumber,
            'ved:street-number' => $this->streetNumber,
            'ved:street-name' => $this->streetName,
            'ved:street-type' => $this->streetType?->value,
            'ved:suburb' => $this->suburb,
            'ved:state' => $this->state?->value,
            'ved:postcode' => $this->postcode,
            'ved:country-code' => CountryCode::Australia->value,
            '_attributes' => [
                'type' => $this->isCurrent ? AddressType::Current->value : AddressType::Previous->value,
            ],
        ];
    }
}
