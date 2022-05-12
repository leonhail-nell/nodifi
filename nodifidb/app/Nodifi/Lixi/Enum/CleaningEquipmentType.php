<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self dryCleaning()
 * @method static self other()
 * @method static self vacuumEquipment()
 * @method static self washersandDryers()
 * @method static self wasteBins()
 *
 * @method static self isDryCleaning(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isVacuumEquipment(int|string $value = null)
 * @method static self isWashersandDryers(int|string $value = null)
 * @method static self isWasteBins(int|string $value = null)
 */
class CleaningEquipmentType extends Enum
{
    protected static function values(): array
    {
        return [
            'dryCleaning' => 'Dry Cleaning',
            'other' => 'Other',
            'vacuumEquipment' => 'Vacuum Equipment',
            'washersandDryers' => 'Washers and Dryers',
            'wasteBins' => 'Waste Bins',
        ];
    }
}
