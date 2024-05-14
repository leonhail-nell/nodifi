<?php

declare(strict_types=1);

namespace App\Nodifi\BrokerBible\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Industry: string
{
    use Values;

    case Medical = 'Medical';

    case Accounting = 'Accounting';

    case RealEstate = 'Real Estate';

    case InsuranceBroking = 'Insurance Broking';

    case FinanceBroking = 'Finance Broking';

    case FinancialPlanning = 'Financial Planning';

    case AlliedHealth = 'Allied health';

    case Specialist = 'Specialist';

    case Pharmacy = 'Pharmacy';

    case Legal = 'Legal';

    case CommercialConstruction = 'Commercial Construction';

    case PreDevelopment = 'Pre-Development';

    case VacantLand = 'Vacant Land';

    case ResidualStock = 'Residual Stock';

    case LeaseDoc = 'Lease Doc';

    case SmallBusiness = 'Small Business';

    case Commercial = 'Commercial';

    public function slug(): string
    {
        return Str::slug($this->value);
    }
}
