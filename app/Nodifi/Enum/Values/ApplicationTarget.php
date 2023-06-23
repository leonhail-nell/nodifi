<?php

namespace App\Nodifi\Enum\Values;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * @method static self lender()
 * @method static self assister()
 * @method static self other()
 * @method static bool isLender(int|string $value = null)
 * @method static bool isAssister(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
#[TypeScript]
class ApplicationTarget extends Value
{
}
