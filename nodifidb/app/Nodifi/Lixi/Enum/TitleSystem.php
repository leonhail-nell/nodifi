<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self company()
 * @method static self oldLaw()
 * @method static self qualified()
 * @method static self torrens()
 * @method static self unregistered()
 *
 * @method static self isCompany(int|string $value = null)
 * @method static self isOldLaw(int|string $value = null)
 * @method static self isQualified(int|string $value = null)
 * @method static self isTorrens(int|string $value = null)
 * @method static self isUnregistered(int|string $value = null)
 */
class TitleSystem extends Enum
{
    protected static function values(): array
    {
        return [
            'company' => 'Company',
            'oldLaw' => 'Old Law',
            'qualified' => 'Qualified',
            'torrens' => 'Torrens',
            'unregistered' => 'Unregistered',
        ];
    }
}
