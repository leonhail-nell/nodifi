<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self altDoc()
 * @method static self fullDoc()
 * @method static self loDoc()
 * @method static self noDoc()
 *
 * @method static self isAltDoc(int|string $value = null)
 * @method static self isFullDoc(int|string $value = null)
 * @method static self isLoDoc(int|string $value = null)
 * @method static self isNoDoc(int|string $value = null)
 */
class DocType extends Enum
{
    protected static function values(): array
    {
        return [
            'altDoc' => 'Alt Doc',
            'fullDoc' => 'Full Doc',
            'loDoc' => 'Lo Doc',
            'noDoc' => 'No Doc',
        ];
    }
}
