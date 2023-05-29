<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class CreditBureauCheckInputType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\ApplicantRole $applicantRole;

    public ?Enum\DealType $dealType;

    public ?int $numOfParty;

    public ?YesNo $businessCustomer;

    public ?PersonNameType $personName;

    public ?CarbonInterface $dateOfBirth;

    public ?DriversLicenceType $driversLicence;

    public ?CompanyNumberType $companyNumber;

    public ?AddressesType $addresses;

    public ?PartnershipType $partnership;

    public ?PrincipalsType $principals;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
