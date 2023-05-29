<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class TaxInvoiceInformationType extends DataTransferObject
{
    public string $UniqueID;

    public ?YesNo $validated;

    public ?WarningMessagesType $warningMessages;

    public ?Money $balance;

    public ?YesNo $madeFor;

    public ?YesNo $matchDeliveryAddress;

    public ?YesNo $includeTrustName;

    public ?YesNo $hasSupplierDetails;

    public ?YesNo $showDeliveryDate;

    public ?CarbonInterface $deliveryDate;

    public ?YesNo $stateDeliveryDate;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
