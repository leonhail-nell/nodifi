<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class StructuredPaymentSchedulesInputValuesType extends DataTransferObject
{
    public string $UniqueID;

    public ?int $terms;

    public ?Enum\YesNo $repaymentsIn;

    public ?float $shading;

    public ?CarbonInterface $contractStartDate;

    public ?float $lenderRate;

    public ?Money $brokerageFee;

    public ?Money $residualBalloon;

    public ?Money $totalAmountFinanced;

    public ?StructuredPaymentFeesType $structuredPaymentFees;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
