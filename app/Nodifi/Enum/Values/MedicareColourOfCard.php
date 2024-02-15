<?php

namespace App\Nodifi\Enum\Values;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self green()
 * @method static self blue()
 * @method static self yellow()
 * @method static bool isGreen(int|string $value = null)
 * @method static bool isBlue(int|string $value = null)
 * @method static bool isYellow(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class MedicareColourOfCard extends Value
{
}
