<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self TFNNotDisclosed()
 * @method static self TFNNotIssued()
 * @method static bool isTFNNotDisclosed(int|string $value = null)
 * @method static bool isTFNNotIssued(int|string $value = null)
 */
class TfnNotProvidedReason extends Enum
{
    protected static function values(): array
    {
        return [
            'TFNNotDisclosed' => 'TFN Not Disclosed',
            'TFNNotIssued' => 'TFN Not Issued',
        ];
    }
}
