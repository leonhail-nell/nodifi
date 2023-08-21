<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Address as BaseAddress;
use App\Lenders\Integrations\Pepper\Enum\Format;
use App\Lenders\Integrations\Pepper\Enum\ResidentialStatus;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Occupancy;
use Illuminate\Support\Str;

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

    public static function fromOccupancy(Occupancy $occupancy): self
    {
        return new static([
            'addressId' => Str::ulid()->toBase58(),
            'format' => Format::nonStandard(),
            'addressLine1' => $occupancy->address->address_line1,
            'suburb' => $occupancy->address->suburb,
            'state' => State::fromNodifi($occupancy->address->state),
            'postcode' => $occupancy->address->postcode,
            'countryCode' => $occupancy->address->country,
            'timeAtAddressInMonths' => $occupancy->start_date->diffInMonths($occupancy->end_date),
            'residentialStatus' => ResidentialStatus::fromNodifi($occupancy->residential_situation),
        ]);
    }
}
