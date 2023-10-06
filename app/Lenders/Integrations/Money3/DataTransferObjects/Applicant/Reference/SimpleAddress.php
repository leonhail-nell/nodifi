<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Reference;

use App\Lenders\Integrations\Money3\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Money3\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\StreetType;
use App\Models\Application\Address;

final class SimpleAddress extends DataTransferObject
{
    public ?string $floor;

    public ?string $note;

    public string $postcode;

    public ?string $propertyName;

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
            'streetType' => StreetType::tryFrom($parameters['streetType']),
        ]));
    }

    public static function fromModel(Address $address): ?self
    {
        if ($address->isOutsideAustralia()) {
            return null;
        }

        return new self([
            'streetNumber' => $address->street_number,
            'streetName' => $address->street_name,
            'suburb' => $address->suburb,
            'postcode' => $address->postcode,
            'state' => State::fromNodifi($address->state),
            'streetType' => StreetType::tryFrom($address->street_type),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray());
    }
}
