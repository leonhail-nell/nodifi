<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address\AddressProperty;
use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address\BoardingOrWithParentContact;
use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address\GovernmentHousingContact;
use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address\MortgageContact;
use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address\RentingContact;
use App\Lenders\Integrations\Money3\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Money3\Enum\AddressType;
use App\Lenders\Integrations\Money3\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\StreetType;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;

final class Address extends DataTransferObject
{
    public AddressType $addressType;

    public ?BoardingOrWithParentContact $boardingOrWithParentsContact;

    public ?string $floor;

    public ?GovernmentHousingContact $governmentHousingContact;

    public ?bool $isDefaultMailingAddress;

    public ?bool $isDefaultResidentialAddress;

    public ?MortgageContact $mortgageContact;

    public ?string $note;

    public string $postcode;

    public ?AddressProperty $property;

    public ?string $propertyName;

    public ?RentingContact $rentingContact;

    public State $state;

    public string $streetName;

    public string $streetNumber;

    public ?StreetType $streetType;

    public string $suburb;

    public ?string $suite;

    public ?string $unit;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'state' => State::from($parameters['state']),
            'streetType' => StreetType::tryFrom($parameters['streetType'] ?? null),
            'addressType' => AddressType::from($parameters['addressType'] ?? null),
        ]));
    }

    public static function fromModel(Occupancy $occupancy): self
    {
        return new self([
            'addressType' => AddressType::fromNodifi($occupancy->occupancy_situation),
            'streetNumber' => $occupancy->address->street_number,
            'streetName' => $occupancy->address->street_name,
            'suburb' => $occupancy->address->suburb,
            'postcode' => $occupancy->address->postcode,
            'state' => State::fromNodifi($occupancy->address->state),
            'isDefaultResidentialAddress' => $occupancy->isCurrent(),
            'isDefaultMailingAddress' => true,
            'property' => AddressProperty::fromModel($occupancy),
            'boardingOrWithParentsContact' => BoardingOrWithParentContact::fromResidentialSituation($occupancy),
            'mortgageContact' => MortgageContact::fromResidentialSituation($occupancy),
            'rentingContact' => RentingContact::fromModel($occupancy->address),
        ]);
    }

    public static function fromPerson(Person $person): array
    {
        return $person->occupancies
            ->reject->isOutsideAustalia()
            ->sortByDesc('start_date')
            ->map(fn (Occupancy $occupancy) => self::fromModel($occupancy))
            ->filter()
            ->values()
            ->toArray();
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'boardingOrWithParentsContact',
            'governmentHousingContact',
            'isDefaultMailingAddress',
            'isDefaultResidentialAddress',
            'mortgageContact',
            'property',
            'rentingContact',
        ]);
    }
}
