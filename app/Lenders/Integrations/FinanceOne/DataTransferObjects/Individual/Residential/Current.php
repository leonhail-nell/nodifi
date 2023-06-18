<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Address;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Address as BaseAddress;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\PointOfContact;
use App\Lenders\Integrations\FinanceOne\Enum\ResidentialStatus;
use App\Models\Application\Occupancy;

final class Current extends BaseAddress
{
    public int $numberOfIndividualsOnLease;

    public PointOfContact $contact;

    public static function fromOccupancy(Occupancy $occupancy): self
    {
        return new self([
            'address' => Address::fromAddress($occupancy->address),
            'duration' => $occupancy->start_date->diffInMonths($occupancy->end_date),
            'status' => ResidentialStatus::fromNodifi($occupancy->residential_situation),
            'numberOfIndividualsOnLease' => $occupancy->isRental() ? $occupancy->lender->financeOne->numberOfIndividualOnLease : 0,
            'contact' => PointOfContact::fromReference($occupancy->application?->references->first->isLandlord()),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'numberOfIndividualsOnLease',
            'contact',
        ]);
    }
}
