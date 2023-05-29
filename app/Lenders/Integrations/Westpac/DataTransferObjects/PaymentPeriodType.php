<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;

final class PaymentPeriodType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\PaymentPeriod\PeriodUnit $periodUnit;

    public ?string $structuredPayments;

    public ?string $paymentType;

    public ?YesNo $paymentInAdvance;

    public ?Enum\PaymentPeriod\RepaymentIn $repaymentIn;

    public ?YesNo $includeNormalPayment;

    public ?YesNo $includeStructuredPayment;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
