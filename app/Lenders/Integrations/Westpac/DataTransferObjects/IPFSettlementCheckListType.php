<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;

final class IPFSettlementCheckListType extends DataTransferObject
{
    public string $UniqueID;

    public ?YesNo $isInsuredParty;

    public ?string $reason;

    public ?YesNo $isInvoiceAttached;

    public ?YesNo $isBankDetailProvided;

    public ?YesNo $isContractStartDateMatchCommencementDate;

    public ?string $taxInvoiceStatus;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
