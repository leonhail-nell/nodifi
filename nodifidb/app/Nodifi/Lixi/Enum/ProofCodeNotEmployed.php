<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self letterFromAppropriateBody()
 * @method static self letterFromGovernment()
 * @method static self letterFromSuperFund()
 * @method static self taxReturn()
 *
 * @method static bool isLetterFromAppropriateBody(int|string $value = null)
 * @method static bool isLetterFromGovernment(int|string $value = null)
 * @method static bool isLetterFromSuperFund(int|string $value = null)
 * @method static bool isTaxReturn(int|string $value = null)
 */
class ProofCodeNotEmployed extends Enum
{
    protected static function values(): array
    {
        return [
            'letterFromAppropriateBody' => 'Letter from Appropriate Body',
            'letterFromGovernment' => 'Letter from Government',
            'letterFromSuperFund' => 'Letter from Super Fund',
            'taxReturn' => 'Tax Return',
        ];
    }
}
