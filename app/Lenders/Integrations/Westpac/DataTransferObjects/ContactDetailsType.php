<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class ContactDetailsType extends DataTransferObject
{
    public string $UniqueID;

    public ?FixedPhoneType $homePhone;

    public ?FixedPhoneType $workPhone;

    public ?FixedPhoneType $homeFax;

    public ?FixedPhoneType $workFax;

    public ?MobilePhoneType $mobilePhone;

    public ?EmailType $email;

    public ?AddressesType $addresses;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
