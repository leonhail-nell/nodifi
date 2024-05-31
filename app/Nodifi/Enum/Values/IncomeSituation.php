<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self current()
 * @method static self secondary()
 * @method static self previous()
 * @method static bool isCurrent(int|string $value = null)
 * @method static bool isSecondary(int|string $value = nullj)
 * @method static bool isPrevious(int|string $value = nullj)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class IncomeSituation extends Value
{
    use TriesFromNull;
}
