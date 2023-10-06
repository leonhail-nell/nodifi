<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\NowFinance\Enum;

use ArchTech\Enums\Values;

enum AdditionalLoanPurpose: string
{
    use Values;

    case Autoupgrade = 'Autoupgrade';

    case BoatPurchase = 'Boat Purchase';

    case CarPurchase = 'Car Purchase';

    case CarRepairs = 'Car Repairs';

    case CaravanPurchase = 'Caravan Purchase';

    case DebtConsolidation = 'Debt Consolidation';

    case DentalExpenses = 'Dental Expenses';

    case EducationalExpenses = 'Educational Expenses';

    case FuneralExpenses = 'Funeral Expenses';

    case HomeImprovements = 'Home Improvements';

    case HouseholdFurnishings = 'Household Furnishings';

    case OtherVehiclePurchase = 'Other Vehicle Purchase';

    case MedicalExpenses = 'Medical Expenses';

    case MortgageCostFunding = 'Mortgage Cost Funding';

    case SportingEquipment = 'Sporting Equipment';

    case Travel = 'Travel';

    case WeddingExpenses = 'Wedding Expenses';

    case Other = 'Other';
}
