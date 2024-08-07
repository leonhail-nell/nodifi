<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self allSignatories()
 * @method static self anyDirectorJointlyWithSecretary()
 * @method static self anyOneDirector()
 * @method static self anyOneSignatory()
 * @method static self anyTwoDirectors()
 * @method static self anyTwoSignatories()
 * @method static self toBeAdvised()
 * @method static bool isAllSignatories(int|string $value = null)
 * @method static bool isAnyDirectorJointlyWithSecretary(int|string $value = null)
 * @method static bool isAnyOneDirector(int|string $value = null)
 * @method static bool isAnyOneSignatory(int|string $value = null)
 * @method static bool isAnyTwoDirectors(int|string $value = null)
 * @method static bool isAnyTwoSignatories(int|string $value = null)
 * @method static bool isToBeAdvised(int|string $value = null)
 */
class MethodOfOperation extends Enum
{
    protected static function values(): array
    {
        return [
            'allSignatories' => 'All Signatories',
            'anyDirectorJointlyWithSecretary' => 'Any Director Jointly With Secretary',
            'anyOneDirector' => 'Any One Director',
            'anyOneSignatory' => 'Any One Signatory',
            'anyTwoDirectors' => 'Any Two Directors',
            'anyTwoSignatories' => 'Any Two Signatories',
            'toBeAdvised' => 'To Be Advised',
        ];
    }
}
