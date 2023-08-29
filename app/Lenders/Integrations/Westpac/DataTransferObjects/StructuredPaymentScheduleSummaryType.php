<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class StructuredPaymentScheduleSummaryType extends DataTransferObject
{
    public ?int $noOfPayments;

    public ?Enum\PaymentInstruction\Frequency $frequency;

    public ?Money $netRental;

    public ?Money $maintenanceFee;

    public ?Money $gst;

    public ?Money $totalRental;

    public ?CarbonInterface $commencingDate;

    public ?CarbonInterface $upToAndIncludingDate;
}
