<?php

namespace App\Nodifi\Enum\Values;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self draft()
 * @method static self review()
 * @method static self submitted()
 * @method static self approved()
 * @method static self committed()
 * @method static self closedLost()
 * @method static self closedWon()
 * @method static bool isDraft(int|string $value = null)
 * @method static bool isReview(int|string $value = null)
 * @method static bool isSubmitted(int|string $value = null)
 * @method static bool isApproved(int|string $value = null)
 * @method static bool isCommitted(int|string $value = null)
 * @method static bool isClosedLost(int|string $value = null)
 * @method static bool isClosedWon(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class ApplicationStatus extends Value
{
}
