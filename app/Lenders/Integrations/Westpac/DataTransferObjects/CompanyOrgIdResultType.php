<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use Carbon\CarbonInterface;

final class CompanyOrgIdResultType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $organisationName;

    public ?string $organisation;

    public ?string $organisationNumber;

    public ?string $tradingName;

    public ?string $ABN;

    public ?string $ACN;

    public ?CarbonInterface $dateABNRegistered;

    public ?string $GSTStatus;

    public ?OrgIdAddressesType $orgIdAddresses;

    public ?OrgIdDirectorsType $directors;

    public ?string $natureOfBusiness;

    public ?string $vedaBusinessNameId;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
