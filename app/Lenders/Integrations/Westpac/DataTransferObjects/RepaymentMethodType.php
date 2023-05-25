<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use Carbon\CarbonInterface;

final class RepaymentMethodType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $repaymentMethodType;

    public ?string $description;

    public ?LenderType $lender;

    public ?CarbonInterface $startDate;

    public ?PeriodType $preferredPeriod;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
