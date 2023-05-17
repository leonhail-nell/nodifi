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
            static::DiagnosticEquipment => 'Diagnostic Equipment',
            static::TherapySystems => 'Therapy Systems',
            static::LaboratoryEquipment => 'Laboratory Equipment',
            static::ImagingEquipment => 'Imaging Equipment',
            static::OtherMedical => 'Other',
            default => $this->value
        };
    }
}
