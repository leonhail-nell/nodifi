<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class PeriodType extends DataTransferObject
{
    public ?CarbonInterface $startDate;

    public ?CarbonInterface $endDate;

    public ?Enum\PaymentPeriod\PeriodUnit $periodUnit;
}
