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
    case debtConsolidation = 'Debt Consolidation';

    case education = 'Education';

    case funeralExpenses = 'Funeral Expenses';

    case furnitureAndAppliances = 'Furniture and Appliances';

    case homeImprovements = 'Home Improvements';

    case medicalExpenses = 'Medical Expenses';

    case motorLeisureVehicle = 'Motor or Leisure Vehicle';

    case other = 'Other';

    case solarEnergy = 'Solar Energy';

    case taxDebt = 'Tax Debt';

    case travel = 'Travel';

    case vehicleRepairs = 'Vehicle Repairs';

    case repairs = 'Repairs';

    case wedding = 'Wedding';
}
