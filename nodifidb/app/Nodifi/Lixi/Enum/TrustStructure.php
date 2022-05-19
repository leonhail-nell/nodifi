<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self cashManagement()
 * @method static self discretionary()
 * @method static self fixed()
 * @method static self hybrid()
 * @method static self simple()
 * @method static self superannuationFund()
 * @method static self unit()
 *
 * @method static bool isCashManagement(int|string $value = null)
 * @method static bool isDiscretionary(int|string $value = null)
 * @method static bool isFixed(int|string $value = null)
 * @method static bool isHybrid(int|string $value = null)
 * @method static bool isSimple(int|string $value = null)
 * @method static bool isSuperannuationFund(int|string $value = null)
 * @method static bool isUnit(int|string $value = null)
 */
class TrustStructure extends Enum
{
    protected static function values(): array
    {
        return [
            'cashManagement' => 'Cash Management',
            'discretionary' => 'Discretionary',
            'fixed' => 'Fixed',
            'hybrid' => 'Hybrid',
            'simple' => 'Simple',
            'superannuationFund' => 'Superannuation Fund',
            'unit' => 'Unit',
        ];
    }
}
