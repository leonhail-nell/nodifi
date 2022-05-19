<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self dryCleaning()
 * @method static self other()
 * @method static self vacuumEquipment()
 * @method static self washersAndDryers()
 * @method static self wasteBins()
 *
 * @method static bool isDryCleaning(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isVacuumEquipment(int|string $value = null)
 * @method static bool isWashersAndDryers(int|string $value = null)
 * @method static bool isWasteBins(int|string $value = null)
 */
class CleaningEquipmentType extends Enum
{
    protected static function values(): array
    {
        return [
            'dryCleaning' => 'Dry Cleaning',
            'other' => 'Other',
            'vacuumEquipment' => 'Vacuum Equipment',
            'washersAndDryers' => 'Washers and Dryers',
            'wasteBins' => 'Waste Bins',
        ];
    }
}
