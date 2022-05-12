<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self diagnosticEquipment()
 * @method static self imagingEquipment()
 * @method static self laboratoryEquipment()
 * @method static self other()
 * @method static self therapySystems()
 *
 * @method static self isDiagnosticEquipment(int|string $value = null)
 * @method static self isImagingEquipment(int|string $value = null)
 * @method static self isLaboratoryEquipment(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isTherapySystems(int|string $value = null)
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
