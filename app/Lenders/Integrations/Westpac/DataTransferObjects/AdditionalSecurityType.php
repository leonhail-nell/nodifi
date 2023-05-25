<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class AdditionalSecurityType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\AdditionalSecurity\SecurityType $securityType;

    public ?Enum\AdditionalSecurity\SubType $subType;

    public ?Enum\AdditionalSecurity\Status $status;

    public ?CarbonInterface $date;

    public ?Money $limit;

    public ?ReferencesType $guarantors;

    public ?string $chargeNumber;

    public ?Enum\AdditionalSecurity\Rank $rank;

    public ?AddressType $address;

    public ?ReferencesType $owners;

    public ?string $description;

    public ?Enum\AdditionalSecurity\Financier $financier;

    public ?BankAccountType $accountNumber;

    public ?string $otherFinancier;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
