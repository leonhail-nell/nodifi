<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\ResidenceType;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\State;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOneSubmitApplicationRequest;
use Illuminate\Support\Arr;

class Address extends SocietyOneSubmitApplicationRequest
{
    public string $city;

    public string $postCode;

    public ResidenceType $residenceType;

    public State $state;

    public string $streetName;

    public string $streetNumber;

    public string $streetType;

    public int $timeAtAddressMonths;

    public int $timeAtAddressYears;

    public ?string $unitNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'state' => State::from(Arr::get($parameters, 'state')),
            'residenceType' => ResidenceType::from(Arr::get($parameters, 'residenceType')),
        ]));
    }

    public static function fromModel(Occupancy $occupancy): ?self
    {
        if (! $occupancy->exists || ! $occupancy->address) {
            return null;
        }

        return new static([
            'streetNumber' => $occupancy->address->street_number,
            'streetName' => $occupancy->address->street_name,
            'streetType' => $occupancy->address->street_type,
            'city' => $occupancy->address->suburb,
            'state' => State::fromNodifi($occupancy->address->state)->value ?? $occupancy->address->state,
            'postCode' => $occupancy->address->postcode,
            'residenceType' => ResidenceType::fromNodifi($occupancy->residential_situation)->value ?? '',
            'timeAtAddressMonths' => $occupancy->months,
            'timeAtAddressYears' => $occupancy->years,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'residenceType' => (string) $this->residenceType,
            'state' => (string) $this->state,
            'unitNumber' => (string) $this->unitNumber,
        ]);
    }
}
