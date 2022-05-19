<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self company()
 * @method static self oldLaw()
 * @method static self qualified()
 * @method static self torrens()
 * @method static self unregistered()
 *
 * @method static bool isCompany(int|string $value = null)
 * @method static bool isOldLaw(int|string $value = null)
 * @method static bool isQualified(int|string $value = null)
 * @method static bool isTorrens(int|string $value = null)
 * @method static bool isUnregistered(int|string $value = null)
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
