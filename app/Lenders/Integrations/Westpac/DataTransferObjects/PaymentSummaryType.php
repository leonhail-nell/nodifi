<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class PaymentSummaryType extends DataTransferObject
{
    public string $UniqueID;

    public ?Money $amount;

    public ?int $numberOfPayments;

    public ?Enum\PaymentPeriod\PeriodUnit $periodUnit;

    public ?Money $disclosedFeesExclGST;

    public ?Money $disclosedFees;

    public ?CarbonInterface $startDate;

    public ?CarbonInterface $endDate;

    public ?Money $periodPaymentGST;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
