<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self federal()
 * @method static self local()
 * @method static self state()
 * @method static bool isFederal(int|string $value = null)
 * @method static bool isLocal(int|string $value = null)
 * @method static bool isState(int|string $value = null)
 */
class LevelOfGovernment extends Enum
{
    protected static function values(): array
    {
        return [
            'federal' => 'Federal',
            'local' => 'Local',
            'state' => 'State',
        ];
    }
}
