<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\ITandAVFinancedGood;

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

    public static function map(): array
    {
        return [
            Purchase::computerHardware()->value => self::ClientComputing->value,
            Purchase::POSSystems()->value => self::PointOfSaleSystem->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::ClientComputing => 'Client Computing',
            self::Peripherals => 'Peripherals',
            self::NetworkInfrastructure => 'Network Infrastructure',
            self::SecurityHardwareAndAppliances => 'Security Hardware and Appliances',
            self::ServerComputing => 'Server Computing',
            self::StorageInfrastructure => 'Storage Infrastructure',
            self::AudioVisual => 'Audio Visual',
            self::Software => 'Software',
            self::PointOfSaleSystem => 'Point of Sale System',
            self::SurveillanceEquipment => 'Surveillance Equipment',
            self::OtherITAndAVEquipment => 'Other',
            default => $this->value
        };
    }
}
