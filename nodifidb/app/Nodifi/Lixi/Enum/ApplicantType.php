<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self borrower()
 * @method static self borrowerAndGuarantor()
 * @method static self guarantor()
 *
 * @method static bool isBorrower(int|string $value = null)
 * @method static bool isBorrowerAndGuarantor(int|string $value = null)
 * @method static bool isGuarantor(int|string $value = null)
 */
class ApplicantType extends Enum
{
    protected static function values(): array
    {
        return [
            'borrower' => 'Borrower',
            'borrowerAndGuarantor' => 'Borrower and Guarantor',
            'guarantor' => 'Guarantor',
        ];
    }
}
