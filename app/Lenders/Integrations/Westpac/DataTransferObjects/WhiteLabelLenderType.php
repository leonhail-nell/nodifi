<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class WhiteLabelLenderType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\YesNo $offPlatformDocs;

    public ?string $whiteLabelLenderName;

    public ?string $ABNACN;

    public ?string $telephone;

    public ?string $email;

    public ?string $cBFootPrintCode;

    public ?string $SPGPPSR;

    public ?string $legalName;

    public ?string $tradingAs;

    public ?string $shortName;

    public ?string $policyText;

    public ?string $officerNumber;

    public ?string $officerEmail;

    public ?string $userId;

    public ?BranchAddressType $lenderAddress;

    public ?BranchAddressType $mailAddress;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
