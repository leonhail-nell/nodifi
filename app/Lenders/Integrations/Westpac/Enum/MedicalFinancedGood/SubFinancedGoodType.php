<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MedicalFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase;

enum SubFinancedGoodType: string implements HasLabel, Nodifiable, SubFinancedGoodTypeContract
{
    use Labellable;
    use MapsToLender;

    case DiagnosticEquipment = 'DiagnosticEquipment';

    case TherapySystems = 'TherapySystems';

    case LaboratoryEquipment = 'LaboratoryEquipment';

    case ImagingEquipment = 'ImagingEquipment';

    case OtherMedical = 'OtherMedical';

    public static function map(): array
    {
        return [
            Purchase::medicalEquipment()->value => self::OtherMedical->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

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
