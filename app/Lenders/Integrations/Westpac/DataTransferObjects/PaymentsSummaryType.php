<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Money\Money;

final class PaymentsSummaryType extends DataTransferObject
{
    public string $UniqueID;

    public ?Money $periodPayment;

    public ?Money $periodPaymentGST;

    public ?Money $periodPaymentExclGST;

    public ?Money $periodPaymentFeesExclGST;

    public ?Money $periodPaymentFees;

    public ?int $numberOfPayments;

    public ?PaymentSummaryType $firstPaymentSummary;

    public ?PaymentSummaryType $lastPaymentSummary;

    public ?PaymentSummaryType $regularPaymentSummary;

    public ?StructuredPaymentsSummaryType $structuredPaymentsSummary;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
