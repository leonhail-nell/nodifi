<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self conditionalApproval()
 * @method static self preApproval()
 * @method static self referredToAssessor()
 * @method static self settlement()
 * @method static self unconditionalApproval()
 * @method static bool isConditionalApproval(int|string $value = null)
 * @method static bool isPreApproval(int|string $value = null)
 * @method static bool isReferredToAssessor(int|string $value = null)
 * @method static bool isSettlement(int|string $value = null)
 * @method static bool isUnconditionalApproval(int|string $value = null)
 */
class PreConditionToStageApplicationInstructions extends Enum
{
    protected static function values(): array
    {
        return [
            'conditionalApproval' => 'Conditional Approval',
            'preApproval' => 'PreApproval',
            'referredToAssessor' => 'Referred to Assessor',
            'settlement' => 'Settlement',
            'unconditionalApproval' => 'Unconditional Approval',
        ];
    }
}
