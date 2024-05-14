<?php

declare(strict_types=1);

namespace App\Nodifi\BrokerBible\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\From;
use ArchTech\Enums\Values;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Category: string
{
    use From;
    use Values;

    case Health = 'Health';

    case ProfessionalServices = 'Professional Services';

    case PropertyDevelopment = 'Property Development';

    case CommercialInvestment = 'Commercial Investment';

    public function slug(): string
    {
        return Str::slug($this->value);
    }
}
