<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self diagnosticEquipment()
 * @method static self imagingEquipment()
 * @method static self laboratoryEquipment()
 * @method static self other()
 * @method static self therapySystems()
 *
 * @method static bool isDiagnosticEquipment(int|string $value = null)
 * @method static bool isImagingEquipment(int|string $value = null)
 * @method static bool isLaboratoryEquipment(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isTherapySystems(int|string $value = null)
 */
class MedicalEquipmentType extends Enum
{
    protected static function values(): array
    {
        return [
            'diagnosticEquipment' => 'Diagnostic Equipment',
            'imagingEquipment' => 'Imaging Equipment',
            'laboratoryEquipment' => 'Laboratory Equipment',
            'other' => 'Other',
            'therapySystems' => 'Therapy Systems',
        ];
    }
}
