<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self camera()
 * @method static self other()
 * @method static self powerTools()
 * @method static self surveyingEquipment()
 * @method static self toolsLaserBeam()
 * @method static self toolsGeneral()
 *
 * @method static bool isCamera(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPowerTools(int|string $value = null)
 * @method static bool isSurveyingEquipment(int|string $value = null)
 * @method static bool isToolsLaserBeam(int|string $value = null)
 * @method static bool isToolsGeneral(int|string $value = null)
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
            'toolsLaserBeam' => 'Tools - Laser Beam',
            'toolsGeneral' => 'Tools General',
        ];
    }
}
