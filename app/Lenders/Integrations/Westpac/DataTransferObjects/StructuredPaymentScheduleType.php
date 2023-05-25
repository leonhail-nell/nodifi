<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class StructuredPaymentScheduleType extends DataTransferObject
{
    public string $UniqueID;

    public ?CarbonInterface $paymentDate;

    public ?Money $netAmount;

    public ?Money $grossAmount;

    public ?Money $gst;

    public ?Money $maintenanceFee;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
