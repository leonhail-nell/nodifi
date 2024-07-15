<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReferralHubFeeType: string
{
    case FlatFee = 'flat-fee';

    case Percentage = 'percentage';
}
