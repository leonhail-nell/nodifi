<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class CFALReplacementType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $customerType;

    public ?Enum\YesNo $financeGoodUnderFinance;

    public ?Enum\YesNo $minusEquity;

    public ?Enum\YesNo $withinFinanceThreshold;

    public ?Enum\YesNo $commitmentsWithin125Percent;

    public ?Enum\YesNo $replacedWithin6Months;

    public ?Enum\YesNo $replacedWithin12Months;

    public ?Enum\YesNo $residualValueEqualsATO;

    public ?Enum\YesNo $borrowersOnContract;

    public ?Enum\YesNo $borrowersWithin2Years;

    public ?string $creditBureauSatisfactory;

    public ?Enum\YesNo $ownResidentialProperty;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
