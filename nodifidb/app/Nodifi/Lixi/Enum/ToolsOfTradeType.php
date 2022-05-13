<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self camera()
 * @method static self other()
 * @method static self powerTools()
 * @method static self surveyingEquipment()
 * @method static self toolsLaserBeam()
 * @method static self toolsGeneral()
 *
 * @method static self isCamera(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPowerTools(int|string $value = null)
 * @method static self isSurveyingEquipment(int|string $value = null)
 * @method static self isToolsLaserBeam(int|string $value = null)
 * @method static self isToolsGeneral(int|string $value = null)
 */
class ToolsOfTradeType extends Enum
{
    protected static function values(): array
    {
        return [
            'camera' => 'Camera',
            'other' => 'Other',
            'powerTools' => 'Power Tools',
            'surveyingEquipment' => 'Surveying Equipment',
            'tools-LaserBeam' => 'Tools - Laser Beam',
            'toolsGeneral' => 'Tools General',
        ];
    }
}
