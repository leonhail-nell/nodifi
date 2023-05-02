<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Format;
use App\Lenders\Integrations\Pepper\Enum\ResidentialStatus;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\StreetDirection;
use App\Lenders\Integrations\Pepper\Enum\StreetType;
use App\Models\Application\Occupancy;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

abstract class Address extends DataTransferObject
{
    public string $addressId;

    public ?string $addressLine1;

    public ?string $addressLine2;

    public Stringable $countryCode;

    public Format $format;

    public ?string $fullAddress;

    public ?string $level;

    public string $postcode;

    public ?string $propertyName;

    public ResidentialStatus $residentialStatus;

    public State $state;

    public ?StreetDirection $streetDirection;

    public ?string $streetName;

    public ?string $streetNumber;

    public ?StreetType $streetType;

    public string $suburb;

    public int $timeAtAddressInMonths;

    public ?string $unitNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'addressId' => (string) $parameters['addressId'],
            'format' => Format::from($parameters['format']),
            'countryCode' => Str::of($parameters['countryCode'])->toCountryCode(),
            'residentialStatus' => ResidentialStatus::from($parameters['residentialStatus']),
            'state' => State::from($parameters['state']),
        ]));
    }

    public static function fromModel(Occupancy $occupancy): self
    {
        return new static([
            'addressId' => $occupancy->address->id,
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
