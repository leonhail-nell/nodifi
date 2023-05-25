<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class BankerDetailsType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $firstName;

    public ?string $lastName;

    public ?string $salaryNumber;

    public ?string $BSB;

    public ?string $jobTitle;

    public ?string $managerNumber;

    public ?string $telephone;

    public ?string $mobile;

    public ?string $fax;

    public ?string $WEFM;

    public ?string $email;

    public ?BranchAddressType $address;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
