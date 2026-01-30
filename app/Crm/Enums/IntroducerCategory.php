<?php

declare(strict_types=1);

namespace App\Crm\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum IntroducerCategory: string
{
    case Accountant = 'Accountant';

    case Lawyer = 'Lawyer';

    case FinancialPlanner = 'Financial Planner';

    case RealEstateAgent = 'Real Estate Agent';

    case ResidentialBroker = 'Residential Broker';

    case OtherBroker = 'Other Broker';

    case Other = 'Other';
}
