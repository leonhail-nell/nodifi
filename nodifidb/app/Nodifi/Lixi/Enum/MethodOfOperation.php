<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self allSignatories()
 * @method static self anyDirectorJointlyWithSecretary()
 * @method static self anyOneDirector()
 * @method static self anyOneSignatory()
 * @method static self anyTwoDirectors()
 * @method static self anyTwoSignatories()
 *
 * @method static self isAllSignatories(int|string $value = null)
 * @method static self isAnyDirectorJointlyWithSecretary(int|string $value = null)
 * @method static self isAnyOneDirector(int|string $value = null)
 * @method static self isAnyOneSignatory(int|string $value = null)
 * @method static self isAnyTwoDirectors(int|string $value = null)
 * @method static self isAnyTwoSignatories(int|string $value = null)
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
        ];
    }
}
