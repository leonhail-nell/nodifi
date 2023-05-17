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
            static::Car => 'Car',
            static::TaxiHireCar => 'Taxi / Hire Car',
            static::LightCommercial => 'Light Commercial',
            static::Truck => 'Truck',
            static::Motorcycle => 'Motorcycle',
            static::Watercraft => 'Watercraft',
            static::Bicycle => 'Bicycle',
            static::BusCoachOrSpecialPurpose => 'Bus / Coach',
            static::Caravan => 'Caravan',
            static::Trailer => 'Trailer',
            static::Bodies => 'Bodies',
            static::Locomotive => 'Locomotive',
            static::RailCars => 'Rail Cars',
            static::OtherMotorVehicleAndTransport => 'Other',
            default => $this->value
        };
    }
}
