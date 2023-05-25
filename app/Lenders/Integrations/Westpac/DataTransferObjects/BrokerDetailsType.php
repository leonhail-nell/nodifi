<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class BrokerDetailsType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $brokerID;

    public ?string $firstName;

    public ?string $lastName;

    public ?string $groupName;

    public ?string $telephone;

    public ?string $mobile;

    public ?string $fax;

    public ?string $email;

    public ?BranchAddressType $address;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
