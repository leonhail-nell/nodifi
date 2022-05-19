<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self fullDoc()
 * @method static self loDoc()
 * @method static self noDoc()
 *
 * @method static bool isFullDoc(int|string $value = null)
 * @method static bool isLoDoc(int|string $value = null)
 * @method static bool isNoDoc(int|string $value = null)
 */
class ApplicationDocType extends Enum
{
    protected static function values(): array
    {
        return [
            'fullDoc' => 'Full Doc',
            'loDoc' => 'Lo Doc',
            'noDoc' => 'No Doc',
        ];
    }
}
