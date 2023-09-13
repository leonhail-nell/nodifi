<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Address;
use App\Models\Application\Business;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;

final class AddressesType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\AddressType[]|null */
    public ?array $address;

    public static function fromBusiness(Business $business): ?self
    {
        return new self([
            'address' => $business->addresses->map(fn (Address $address) => AddressType::fromAddress(
                $address,
                Enum\Address\AddressPurposeType::Business,
                startAndEndDates: $business->date_registered_abn ? StartAndEndDatesType::fromBusiness($business) : null,
            ))->values()->all(),
        ]);
    }

    public static function fromPerson(Person $person): ?self
    {
        return new self([
            'address' => $person->occupancies->map(
                fn (Occupancy $occupancy) => AddressType::fromOccupancy($occupancy)
            )->values()->all(),
        ]);
    }
}
