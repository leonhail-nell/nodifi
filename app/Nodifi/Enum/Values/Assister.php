<?php

namespace App\Nodifi\Enum\Values;

use App\Jobs\Salesforce\FlowCompleted;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * @method static self nodifiReferralHub()
 * @method static self isNodifiReferralHub(int|string $value = null)
 */
#[TypeScript]
class Assister extends Value
{
    public function flowCompletedClass(): string
    {
        return FlowCompleted::class;
    }
}
