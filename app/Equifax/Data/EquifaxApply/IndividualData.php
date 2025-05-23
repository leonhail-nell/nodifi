<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Enums\Gender;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Support\Arrayable;

final readonly class IndividualData implements Arrayable
{
    public function __construct(
        public string $firstName,
        public ?string $middleName,
        public string $lastName,
        public Gender $gender,
        public CarbonImmutable $dateOfBirth,
        public ?string $driversLicenceNumber,
        public ?string $employerName,
        public AddressData $currentAddress,
        public ?AddressData $previousAddress,
    ) {}

    public static function fromArray(array $array): self
    {
        return new self(
            firstName: $array['firstGivenName'] ?? '',
            middleName: $array['otherGivenName'] ?? null,
            lastName: $array['familyName'] ?? '',
            gender: Gender::tryFrom($array['gender']) ?: Gender::Unknown,
            dateOfBirth: CarbonImmutable::parse($array['dateOfBirth'] ?? ''),
            driversLicenceNumber: $array['driversLicenceNumber'] ?? null,
            employerName: $array['employerName'] ?? null,
            currentAddress: AddressData::fromArray($array['currentAddress'] ?? [], isCurrentAddress: true),
            previousAddress: isset($array['previousAddress'])
                ? AddressData::fromArray($array['previousAddress'])
                : null,
        );
    }

    public function toArray(): array
    {
        return [
            'ved:current-name' => array_filter([
                'ved:family-name' => $this->lastName,
                'ved:first-given-name' => $this->firstName,
                'ved:other-given-name' => $this->middleName,
            ]),
            'ved:addresses' => [
                'ved:address' => array_filter([
                    $this->currentAddress->toArray(),
                    $this->previousAddress?->toArray(),
                ]),
            ],
            ...filled($this->driversLicenceNumber)
                ? [
                    'ved:drivers-licence' => [
                        'ved:number' => $this->driversLicenceNumber,
                    ],
                ]
                : [],
            'ved:gender-code' => $this->gender->value,
            'ved:date-of-birth' => $this->dateOfBirth->format('Y-m-d'),
            ...filled($this->employerName)
                ? [
                    'ved:employment' => [
                        'ved:employer' => [
                            'ved:name' => $this->employerName,
                            '_attributes' => [
                                'type' => 'C',
                            ],
                        ],
                    ],
                ]
                : [],
        ];
    }
}
