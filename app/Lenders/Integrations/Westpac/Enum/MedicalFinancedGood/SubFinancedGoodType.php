<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MedicalFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case DiagnosticEquipment = 'DiagnosticEquipment';

    case TherapySystems = 'TherapySystems';

    case LaboratoryEquipment = 'LaboratoryEquipment';

    case ImagingEquipment = 'ImagingEquipment';

    case OtherMedical = 'OtherMedical';

    public function label(): string
    {
        return match ($this) {
            self::DiagnosticEquipment => 'Diagnostic Equipment',
            self::TherapySystems => 'Therapy Systems',
            self::LaboratoryEquipment => 'Laboratory Equipment',
            self::ImagingEquipment => 'Imaging Equipment',
            self::OtherMedical => 'Other',
            default => $this->value
        };
    }
}
