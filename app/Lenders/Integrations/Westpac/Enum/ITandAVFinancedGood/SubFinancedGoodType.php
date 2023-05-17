<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\ITandAVFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case ClientComputing = 'ClientComputing';

    case Peripherals = 'Peripherals';

    case NetworkInfrastructure = 'NetworkInfrastructure';

    case SecurityHardwareAndAppliances = 'SecurityHardwareAndAppliances';

    case ServerComputing = 'ServerComputing';

    case StorageInfrastructure = 'StorageInfrastructure';

    case AudioVisual = 'AudioVisual';

    case Software = 'Software';

    case PointOfSaleSystem = 'PointOfSaleSystem';

    case SurveillanceEquipment = 'SurveillanceEquipment';

    case OtherITAndAVEquipment = 'OtherITAndAVEquipment';

    public function label(): string
    {
        return match ($this) {
            static::ClientComputing => 'Client Computing',
            static::Peripherals => 'Peripherals',
            static::NetworkInfrastructure => 'Network Infrastructure',
            static::SecurityHardwareAndAppliances => 'Security Hardware and Appliances',
            static::ServerComputing => 'Server Computing',
            static::StorageInfrastructure => 'Storage Infrastructure',
            static::AudioVisual => 'Audio Visual',
            static::Software => 'Software',
            static::PointOfSaleSystem => 'Point of Sale System',
            static::SurveillanceEquipment => 'Surveillance Equipment',
            static::OtherITAndAVEquipment => 'Other',
            default => $this->value
        };
    }
}
