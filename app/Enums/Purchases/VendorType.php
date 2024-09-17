<?php

declare(strict_types=1);

namespace App\Enums\Purchases;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum VendorType: string
{
    use TriesFromNull, Values;

    case Dealer = 'Dealer';

    case Private = 'Private';
}
