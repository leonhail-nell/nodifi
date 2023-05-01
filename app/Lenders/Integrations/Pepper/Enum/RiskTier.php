<?php

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self A()
 * @method static self B()
 * @method static self C()
 * @method static bool isA(int|string $value = null)
 * @method static bool isB(int|string $value = null)
 * @method static bool isC(int|string $value = null)
 */
class RiskTier extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }
}
