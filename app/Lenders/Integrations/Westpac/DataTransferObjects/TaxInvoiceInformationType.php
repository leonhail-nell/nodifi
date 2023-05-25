<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class TaxInvoiceInformationType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\YesNo $validated;

    public ?WarningMessagesType $warningMessages;

    public ?Money $balance;

    public ?Enum\YesNo $madeFor;

    public ?Enum\YesNo $matchDeliveryAddress;

    public ?Enum\YesNo $includeTrustName;

    public ?Enum\YesNo $hasSupplierDetails;

    public ?Enum\YesNo $showDeliveryDate;

    public ?CarbonInterface $deliveryDate;

    public ?Enum\YesNo $stateDeliveryDate;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
