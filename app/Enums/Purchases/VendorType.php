<?php

declare(strict_types=1);

namespace App\Enums\Purchases;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum VendorType: string
{
    use Values;

    case Dealer = 'Dealer';

    case Private = 'Private';
}
