<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self reducing()
 * @method static self revolving()
 * @method static bool isReducing(int|string $value = null)
 * @method static bool isRevolving(int|string $value = null)
 */
class MasterAgreementType extends Enum
{
    protected static function values(): array
    {
        return [
            'reducing' => 'Reducing',
            'revolving' => 'Revolving',
        ];
    }
}
