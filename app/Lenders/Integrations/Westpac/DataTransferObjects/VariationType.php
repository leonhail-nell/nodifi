<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class VariationType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $agreementType;

    public ?string $contractNumber;

    public ?CarbonInterface $originalStartDate;

    public ?CarbonInterface $originalMaturityDate;

    public ?string $repaymentFrequency;

    public ?string $repaymentsIn;

    public ?Money $currentRepaymentAmount;

    public ?Money $GSTAmount;

    public ?Money $currentNetRepaymentAmount;

    public ?Money $variationAmount;

    public ?Money $variationAmountNonGST;

    public ?Money $variationGST;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
