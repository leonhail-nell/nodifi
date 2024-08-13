<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self bandA()
 * @method static self bandB()
 * @method static self bandC()
 * @method static self bandD()
 * @method static bool isBandA(int|string $value = null)
 * @method static bool isBandB(int|string $value = null)
 * @method static bool isBandC(int|string $value = null)
 * @method static bool isBandD(int|string $value = null)
 */
class LvrBand extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    protected static function values(): array
    {
        return [
            'bandA' => 'BAND_A',
            'bandB' => 'BAND_B',
            'bandC' => 'BAND_C',
            'bandD' => 'BAND_D',
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }
}
