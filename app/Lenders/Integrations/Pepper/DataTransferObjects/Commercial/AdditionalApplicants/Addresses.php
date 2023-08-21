<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Addresses\CurrentAddress;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Addresses\PreviousAddress;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Address;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Models\Application\Business;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;

class Addresses extends DataTransferObject
{
    public ?CurrentAddress $currentAddress;

    /**
     * @var \App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Addresses\PreviousAddress[]|null
     */
    public ?array $previousAddress;

    public ?Address $tradingAddress;

    public static function fromBusiness(Business $business): ?self
    {
        if ($business->addresses->isEmpty()) {
            return null;
        }

        return new static([
            'tradingAddress' => Address::fromAddress($business->addresses->first()),
        ]);
    }

    public static function fromPerson(Person $person): self
    {
        return new self([
            'currentAddress' => CurrentAddress::fromOccupancy($person->current_occupancy),
            'previousAddress' => self::previousAddresses($person),
        ]);
    }

    /**
     * @return \App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Addresses\PreviousAddress[]|null
     */
    protected static function previousAddresses(Person $person): ?array
    {
        return $person
            ->occupancies
            ->filter(fn (Occupancy $occupancy) => $occupancy->address && $occupancy->isPrevious())
            ->map(fn (Occupancy $occupancy) => PreviousAddress::fromOccupancy($occupancy))
            ->values()
            ->toArray();
    }
}
