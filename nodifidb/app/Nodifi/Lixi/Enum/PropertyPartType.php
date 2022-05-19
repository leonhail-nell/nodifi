<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self carSpace()
 * @method static self garage()
 * @method static self grannyFlat()
 * @method static self roomWithinMainResidence()
 *
 * @method static bool isCarSpace(int|string $value = null)
 * @method static bool isGarage(int|string $value = null)
 * @method static bool isGrannyFlat(int|string $value = null)
 * @method static bool isRoomWithinMainResidence(int|string $value = null)
 */
class PropertyPartType extends Enum
{
    protected static function values(): array
    {
        return [
            'carSpace' => 'Car Space',
            'garage' => 'Garage',
            'grannyFlat' => 'Granny Flat',
            'roomWithinMainResidence' => 'Room Within Main Residence',
        ];
    }
}
