<?php

namespace App\Nodifi\Enum\Values;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self friend()
 * @method static self familyMember()
 * @method static self accountant()
 * @method static self landlordReAgent()
 * @method static self landlordPrivate()
 * @method static self trade()
 * @method static self workColleague()
 * @method static bool isFriend(int|string $value = null)
 * @method static bool isFamilyMember(int|string $value = null)
 * @method static bool isAccountant(int|string $value = null)
 * @method static bool isLandlordReAgent(int|string $value = null)
 * @method static bool isLandlordPrivate(int|string $value = null)
 * @method static bool isTrade(int|string $value = null)
 * @method static bool isWorkColleague(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Relationship extends Value
{
}
