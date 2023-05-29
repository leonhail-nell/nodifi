<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;

final class AddressType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\Address\AddressPurposeType $addressPurposeType;

    public ?Enum\Address\ResidentialStatus $residentialStatus;

    public ?Enum\Address\BusinessPremisesStatus $businessPremisesStatus;

    public ?StdAddressType $stdAddress;

    public ?PoBoxAddressType $poBoxAddress;

    public ?DxBoxAddressType $dxBoxAddress;

    public ?NonStdAddressType $nonStdAddress;

    public ?string $townCity;

    public ?Enum\State $state;

    public ?string $postcode;

    public ?Enum\Country $country;

    public ?string $housingStatus;

    public ?StartAndEndDatesType $startAndEndDates;

    public ?DurationType $duration;

    public ?YesNo $preferredContactMethod;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
