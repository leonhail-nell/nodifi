<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self inArrears()
 * @method static self inAdvance()
 * @method static bool isInArrears(int|string $value = null)
 * @method static bool isInAdvance(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class PaymentTerm extends Value
{
    use TriesFromNull;
}
