<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MotorVehicleCarExistLoan;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case Car = 'Car';

    case TaxiHireCar = 'TaxiHireCar';

    case LightCommercial = 'LightCommercial';

    case Truck = 'Truck';

    case Motorcycle = 'Motorcycle';

    case Watercraft = 'Watercraft';

    case Bicycle = 'Bicycle';

    case BusCoachOrSpecialPurpose = 'BusCoachOrSpecialPurpose';

    case Caravan = 'Caravan';

    case Trailer = 'Trailer';

    case Bodies = 'Bodies';

    case Locomotive = 'Locomotive';

    case RailCars = 'RailCars';

    case OtherMotorVehicleAndTransport = 'OtherMotorVehicleAndTransport';

    public function label(): string
    {
        return match ($this) {
            self::Car => 'Car',
            self::TaxiHireCar => 'Taxi / Hire Car',
            self::LightCommercial => 'Light Commercial',
            self::Truck => 'Truck',
            self::Motorcycle => 'Motorcycle',
            self::Watercraft => 'Watercraft',
            self::Bicycle => 'Bicycle',
            self::BusCoachOrSpecialPurpose => 'Bus / Coach',
            self::Caravan => 'Caravan',
            self::Trailer => 'Trailer',
            self::Bodies => 'Bodies',
            self::Locomotive => 'Locomotive',
            self::RailCars => 'Rail Cars',
            self::OtherMotorVehicleAndTransport => 'Other',
            default => $this->value
        };
    }
}
