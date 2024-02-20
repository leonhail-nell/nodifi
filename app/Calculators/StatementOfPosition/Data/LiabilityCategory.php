<?php

declare(strict_types=1);

namespace App\Calculators\StatementOfPosition\Data;

enum LiabilityCategory: string
{
    case CreditCardsAndOverdrafts = 'Credit Cards & Overdrafts';

    case Mortgages = 'Mortgages';

    case InvesementAndMarginLoans = 'Investment & Margin Loans';

    case VehicleAndEquipmentLoans = 'Vehicle & Equipment Loans';

    case BusinessLoans = 'Business Loans';

    case OtherLoans = 'Other Loans';
}
