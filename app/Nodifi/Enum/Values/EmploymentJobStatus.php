<?php

namespace App\Nodifi\Enum\Values;

use App\Concerns\Enum\MakeWhenFilled;
use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self casual()
 * @method static self contract()
 * @method static self selfEmployedSoleTrader()
 * @method static self selfEmployedCompany()
 * @method static self selfEmployedOther()
 * @method static self notGainFullyEmployed()
 * @method static self otherIncome()
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isCasual(int|string $value = null)
 * @method static bool isContract(int|string $value = null)
 * @method static bool isSelfEmployedSoleTrader(int|string $value = null)
 * @method static bool isSelfEmployedCompany(int|string $value = null)
 * @method static bool isSelfEmployedOther(int|string $value = null)
 * @method static bool isNotGainFullyEmployed(int|string $value = null)
 * @method static bool isOtherIncome(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class EmploymentJobStatus extends Value
{
    use MakeWhenFilled;
    use TriesFromNull;
}
