<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Addresses;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\Address;
use App\Lenders\Integrations\Pepper\Enum\Format;
use App\Lenders\Integrations\Pepper\Enum\ResidentialStatus;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Occupancy;

final class CurrentAddress extends Address
{
    public bool $mailingAsResidential;

    public ResidentialStatus $residentialStatus;

    public static function fromModel(Occupancy $occupancy): self
    {
        return new self([
            'addressId' => $occupancy->address->id,
            'mailingAsResidential' => boolval($occupancy->lender_pepper_is_mailing_residential),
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

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'mailingAsResidential',
            'timeAtAddressInMonths',
        ]);
    }
}
