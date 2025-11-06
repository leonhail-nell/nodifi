<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects;

use App\Lenders\Integrations\Pepper\Enum\Format;
use App\Lenders\Integrations\Pepper\Enum\State;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class Address extends DataTransferObject
{
    public string $addressId;

    public string $addressLine1;

    public Stringable $countryCode;

    public Format $format;

    public string $postcode;

    public ?State $state;

    public string $suburb;

    public function __construct(array $parameters = [])
    {
        // We account for countryCode being `null`, because we assume this to be Australia
        $country = Str::of($parameters['countryCode'] ?: 'Australia')->toCountryCode();
        $state = $country->is(Str::of('Australia')->toCountryCode()) ? State::from($parameters['state']) : State::INT();

        parent::__construct(array_merge($parameters, [
            'addressId' => (string) $parameters['addressId'],
            'format' => Format::nonStandard(),
            'countryCode' => $country,
            'state' => $state,
        ]));
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'mailingAsResidential',
            'timeAtAddressInMonths',
            'postalAddressSameAsTrading',
            'registeredAddressSameAsTrading',
        ]);
    }
}
