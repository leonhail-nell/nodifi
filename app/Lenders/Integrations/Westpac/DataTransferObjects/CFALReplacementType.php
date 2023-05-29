<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;

final class CFALReplacementType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $customerType;

    public ?YesNo $financeGoodUnderFinance;

    public ?YesNo $minusEquity;

    public ?YesNo $withinFinanceThreshold;

    public ?YesNo $commitmentsWithin125Percent;

    public ?YesNo $replacedWithin6Months;

    public ?YesNo $replacedWithin12Months;

    public ?YesNo $residualValueEqualsATO;

    public ?YesNo $borrowersOnContract;

    public ?YesNo $borrowersWithin2Years;

    public ?string $creditBureauSatisfactory;

    public ?YesNo $ownResidentialProperty;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
