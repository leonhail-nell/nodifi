<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Enum;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum BrandImageType: string
{
    case LargeLight = 'large-light';

    case LargeDark = 'large-dark';

    case SmallLight = 'small-light';

    case Crm = 'crm';

    case IntroducerPortalHero = 'introducer-portal-hero';
}
