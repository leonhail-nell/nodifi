<?php

namespace App\Nodifi\Enum\Values;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * @method static self green()
 * @method static self blue()
 * @method static self yellow()
 * @method static bool isGreen(int|string $value = null)
 * @method static bool isBlue(int|string $value = null)
 * @method static bool isYellow(int|string $value = null)
 */
#[TypeScript]
class MedicareColourOfCard extends Value
{
}
