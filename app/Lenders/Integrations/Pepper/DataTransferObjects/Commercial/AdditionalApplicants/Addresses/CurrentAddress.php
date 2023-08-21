<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Addresses;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Address;
use App\Lenders\Integrations\Pepper\Enum\Format;
use App\Lenders\Integrations\Pepper\Enum\ResidentialStatus;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Occupancy;
use Illuminate\Support\Str;

final class CurrentAddress extends Address
{
    public bool $mailingAsResidential;

    public ResidentialStatus $residentialStatus;

    public static function fromOccupancy(Occupancy $occupancy): self
    {
        return new self([
            'addressId' => Str::ulid()->toBase58(),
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
