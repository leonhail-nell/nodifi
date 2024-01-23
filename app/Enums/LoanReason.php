<?php

declare(strict_types=1);

namespace App\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum LoanReason: string
{
    case DebtConsolidation = 'Debt Consolidation';

    case Education = 'Education';

    case FuneralExpenses = 'Funeral Expenses';

    case FurnitureAndAppliances = 'Furniture and Appliances';

    case HomeImprovements = 'Home Improvements';

    case MedicalExpenses = 'Medical Expenses';

    case MotorLeisureVehicle = 'Motor or Leisure Vehicle';

    case Other = 'Other';

    case SolarEnergy = 'Solar Energy';

    case TaxDebt = 'Tax Debt';

    case Travel = 'Travel';

    case VehicleRepairs = 'Vehicle Repairs';

    case Repairs = 'Repairs';

    case Wedding = 'Wedding';
}
