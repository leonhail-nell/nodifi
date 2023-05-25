<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class IPFSettlementCheckListType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\YesNo $isInsuredParty;

    public ?string $reason;

    public ?Enum\YesNo $isInvoiceAttached;

    public ?Enum\YesNo $isBankDetailProvided;

    public ?Enum\YesNo $isContractStartDateMatchCommencementDate;

    public ?string $taxInvoiceStatus;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
