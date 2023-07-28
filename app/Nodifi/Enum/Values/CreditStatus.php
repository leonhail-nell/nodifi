<?php

namespace App\Nodifi\Enum\Values;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * @method static self noInfringements()
 * @method static self paidInfringements()
 * @method static self unpaidInfringements()
 * @method static self unsure()
 * @method static self isNoInfringements(int|string $value = null)
 * @method static self isPaidInfringements(int|string $value = null)
 * @method static self isUnpaidInfringements(int|string $value = null)
 * @method static self isUnsure(int|string $value = null)
 */
#[TypeScript]
class CreditStatus extends Value
{
}
