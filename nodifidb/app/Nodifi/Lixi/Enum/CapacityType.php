<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self banker()
 * @method static self borrower()
 * @method static self director()
 * @method static self guarantor()
 * @method static self system()
 * @method static self trustee()
 *
 * @method static bool isBanker(int|string $value = null)
 * @method static bool isBorrower(int|string $value = null)
 * @method static bool isDirector(int|string $value = null)
 * @method static bool isGuarantor(int|string $value = null)
 * @method static bool isSystem(int|string $value = null)
 * @method static bool isTrustee(int|string $value = null)
 */
class CapacityType extends Enum
{
    protected static function values(): array
    {
        return [
            'banker' => 'Banker',
            'borrower' => 'Borrower',
            'director' => 'Director',
            'guarantor' => 'Guarantor',
            'system' => 'System',
            'trustee' => 'Trustee',
        ];
    }
}
