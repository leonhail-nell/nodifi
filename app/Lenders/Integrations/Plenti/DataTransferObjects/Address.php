<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Lookups\Plenti\State;
use Illuminate\Support\Arr;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Address extends FlexibleDataTransferObject
{
    public string $postCode;

    public State $state;

    public string $street;

    public string $streetNumber;

    public string $suburb;

    public ?string $unitNumber;

    public int $yearsAtAddress;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'state' => State::from(Arr::get($parameters, 'state')),
            'yearsAtAddress' => $this->yearsAtAddress(Arr::get($parameters, 'yearsAtAddress')),
        ]));
    }

    public static function fromModel(Occupancy $occupancy): ?self
    {
        if (! $occupancy->exists || ! $occupancy->address) {
            return null;
        }

        return new static([
            'streetNumber' => $occupancy->address->street_number,
            'street' => $occupancy->address->street,
            'suburb' => $occupancy->address->suburb,
            'postCode' => $occupancy->address->postcode,
            'state' => State::fromNodifi(static::getState($occupancy)),
            'yearsAtAddress' => $occupancy->years,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'state' => (string) $this->state,
            'street_number' => $this->streetNumber,
            'unitNumber' => (string) $this->unitNumber,
            'yearsAtAddress' => (string) $this->yearsAtAddress,
        ]);
    }

    private function yearsAtAddress(int $years): int
    {
        return DataHelpers::getTheNearestNumber([0, 1, 2, 3, 4, 5, 10], $years);
    }

    private static function getState(Occupancy $occupancy)
    {
        if ($occupancy->isPrevious() && Country::outsideAustralia($occupancy->address->country)) {
            return $occupancy->application->primaryApplicant()->current_occupancy->address->state;
        }

        return $occupancy->address->state;
    }
}
