<?php

declare(strict_types=1);

namespace App\Calculators\StatementOfPosition\Data;

enum AssetCategory: string
{
    case CashInBank = 'Cash in Bank';

    case Property = 'Property';

    case InvestmentsAndSuper = 'Invesements and Superannuation';

    case VehiclesAndEquipment = 'Vehicles and Equipment';

    case BusinessInvestments = 'Business Invesetments';

    case OtherAssets = 'Other Assets';
}
