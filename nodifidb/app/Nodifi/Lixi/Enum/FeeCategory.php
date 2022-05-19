<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self bank()
 * @method static self government()
 * @method static self mortgageInsurer()
 * @method static self other()
 * @method static self valuer()
 *
 * @method static bool isBank(int|string $value = null)
 * @method static bool isGovernment(int|string $value = null)
 * @method static bool isMortgageInsurer(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isValuer(int|string $value = null)
 */
class FeeCategory extends Enum
{
    protected static function values(): array
    {
        return [
            'bank' => 'Bank',
            'government' => 'Government',
            'mortgageInsurer' => 'Mortgage Insurer',
            'other' => 'Other',
            'valuer' => 'Valuer',
        ];
    }
}
