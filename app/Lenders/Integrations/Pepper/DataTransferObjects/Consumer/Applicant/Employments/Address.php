<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Employments;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Format;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\StreetDirection;
use App\Lenders\Integrations\Pepper\Enum\StreetType;
use App\Models\Application\Address as NodifiAddress;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class Address extends DataTransferObject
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

    public State $state;

    public ?StreetDirection $streetDirection;

    public ?string $streetName;

    public ?string $streetNumber;

    public ?StreetType $streetType;

    public string $suburb;

    public ?string $unitNumber;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'addressId' => (string) $parameters['addressId'],
            'format' => Format::from($parameters['format']),
            'state' => State::from($parameters['state']),
            'streetType' => StreetType::tryFrom($parameters['streetType'] ?? null),
            'countryCode' => Str::of($parameters['countryCode'])->toCountryCode(),
        ]));
    }

    public static function fromModel(NodifiAddress $address): self
    {
        return new self([
            'addressId' => $address->external_identifier,
            'format' => Format::nonStandard(),
            'addressLine1' => $address->address_line1 ?: '',
            'suburb' => $address->suburb ?: '',
            'state' => State::fromNodifi($address->state),
            'postcode' => $address->postcode,
            'countryCode' => $address->country,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray());
    }
}
