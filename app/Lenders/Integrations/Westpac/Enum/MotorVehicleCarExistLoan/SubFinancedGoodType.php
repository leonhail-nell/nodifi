<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MotorVehicleCarExistLoan;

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

    public static function map(): array
    {
        return [
            Purchase::motorVehicle()->value => self::Car->value,
            Purchase::boatMoared()->value => self::Watercraft->value,
            Purchase::boatTrailered()->value => self::Watercraft->value,
            Purchase::camperTrailer()->value => self::Trailer->value,
            Purchase::caravan()->value => self::Caravan->value,
            Purchase::horseFloat()->value => self::OtherMotorVehicleAndTransport->value,
            Purchase::jetski()->value => self::Watercraft->value,
            Purchase::lightTrailer()->value => self::Trailer->value,
            Purchase::marineEngine()->value => self::OtherMotorVehicleAndTransport->value,
            Purchase::motorbikeRoadRegistered()->value => self::Motorcycle->value,
            Purchase::motorhome()->value => self::Trailer->value,
            Purchase::trailBikeUnregistered()->value => self::Motorcycle->value,
            Purchase::bus()->value => self::BusCoachOrSpecialPurpose->value,
            Purchase::trailerTruck()->value => self::Truck->value,
            Purchase::rigidTruck45t()->value => self::Truck->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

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
