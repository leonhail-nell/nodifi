<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects;

use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Lookups\Wisr\ResidencyStatus;
use App\Nodifi\Enum\Values\Lookups\Wisr\State;
use App\Nodifi\Enum\Values\State as NodifiState;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;

final class Address extends DataTransferObject
{
    public ?string $addressType;

    public ?string $endDate;

    public bool $isPrimary;

    public string $postcode;

    public ?string $propertyContactName;

    public ?string $propertyContactNumber;

    public ?string $propertyName;

    public ResidencyStatus $residencyStatus;

    public string $startDate;

    public State $state;

    public string $streetName;

    public string $streetNumber;

    public ?string $streetType;

    public string $suburb;

    public ?string $unit;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'residencyStatus' => ResidencyStatus::from($parameters['residencyStatus']),
            'state' => State::from($parameters['state']),
            'streetType' => Str::lower($parameters['streetType']),
        ]));
    }

    public static function fromModel(Occupancy $occupancy): ?static
    {
        if (is_null($occupancy->address)) {
            return null;
        }

        // Wisr does not accept non-Australian addresses, so we omit those. This
        // is most relevant for previous address history. Wisr will determine
        // residential stability during standard credit assessment process.
        if (Country::outsideAustralia($occupancy->address->country) || NodifiState::checkOutsideAustralia($occupancy->address->state)) {
            return null;
        }

        return new self([
            'endDate' => $occupancy->end_date?->format('m/Y') ?? null,
            'isPrimary' => $occupancy->isCurrent(),
            'postcode' => $occupancy->address->postcode,
            'propertyContactName' => $occupancy->address->references->first()?->name,
            'propertyContactNumber' => $occupancy->address->references->first()?->phone,
            'residencyStatus' => ResidencyStatus::fromNodifi($occupancy->residential_situation),
            'startDate' => $occupancy->start_date?->format('m/Y'),
            'state' => State::fromNodifi($occupancy->address->state),
            'streetName' => $occupancy->address->street_name,
            'streetNumber' => $occupancy->address->street_number,
            'streetType' => $occupancy->address->street_type,
            'suburb' => $occupancy->address->suburb,
        ]);
    }

    public static function fromPerson(Person $person): array
    {
        return $person->occupancies
            ->sortByDesc('start_date')
            ->map(fn (Occupancy $occupancy) => static::fromModel($occupancy))
            ->filter()
            ->values()
            ->toArray();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'residencyStatus' => (string) $this->residencyStatus,
            'state' => (string) $this->state,
            'streetType' => (string) $this->streetType,
        ]);
    }
}
