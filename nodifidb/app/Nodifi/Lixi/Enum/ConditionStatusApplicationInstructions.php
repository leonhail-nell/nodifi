<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self notSatisfied()
 * @method static self open()
 * @method static self referredToAssessor()
 * @method static self satisfied()
 * @method static self waived()
 *
 * @method static bool isNotSatisfied(int|string $value = null)
 * @method static bool isOpen(int|string $value = null)
 * @method static bool isReferredToAssessor(int|string $value = null)
 * @method static bool isSatisfied(int|string $value = null)
 * @method static bool isWaived(int|string $value = null)
 */
class ConditionStatusApplicationInstructions extends Enum
{
    protected static function values(): array
    {
        return [
            'notSatisfied' => 'Not Satisfied',
            'open' => 'Open',
            'referredToAssessor' => 'Referred to Assessor',
            'satisfied' => 'Satisfied',
            'waived' => 'Waived',
        ];
    }
}
