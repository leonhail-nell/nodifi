<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Address as BaseAddress;
use App\Lenders\Integrations\Pepper\Enum\Format;
use App\Lenders\Integrations\Pepper\Enum\ResidentialStatus;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Occupancy;

class Address extends BaseAddress
{
    public ResidentialStatus $residentialStatus;

    public int $timeAtAddressInMonths;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'residentialStatus' => ResidentialStatus::from($parameters['residentialStatus']),
        ]));
    }

    public static function fromModel(Occupancy $occupancy): self
    {
        return new static([
            'addressId' => $occupancy->address?->external_identifier ?: '',
            'format' => Format::nonStandard(),
            'addressLine1' => $occupancy->address?->address_line1 ?: '',
            'suburb' => $occupancy->address?->suburb ?: '',
            'state' => State::fromNodifi($occupancy->address?->state),
            'postcode' => $occupancy->address?->postcode,
            'countryCode' => $occupancy->address?->country,
            'timeAtAddressInMonths' => $occupancy->duration_in_months,
            'residentialStatus' => ResidentialStatus::fromNodifi($occupancy->residential_situation),
        ]);
    }
}
