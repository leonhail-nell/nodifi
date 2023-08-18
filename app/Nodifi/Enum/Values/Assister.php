<?php

namespace App\Nodifi\Enum\Values;

use App\Jobs\Salesforce\FlowCompleted;
use App\Jobs\Salesforce\Nectar\FlowCompleted as NectarFlowCompleted;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * @method static self nectarReferralHub()
 * @method static self nodifiReferralHub()
 * @method static self isNectarReferralHub(int|string $value = null)
 * @method static self isNodifiReferralHub(int|string $value = null)
 */
#[TypeScript]
class Assister extends Value
{
    public function flowCompletedClass(): string
    {
        return [
            'nectar-referral-hub' => NectarFlowCompleted::class,
        ][$this->value] ?? FlowCompleted::class;
    }
}
