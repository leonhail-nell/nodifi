<?php

declare(strict_types=1);

namespace App\Enums\Widget;

use App\Enums\Quote;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum AssetType: string
{
    case Car = 'Car';

    case RegisteredBike = 'Registered Bike';

    case UnregisteredBike = 'Unregistered Bike';

    case TraileredBoat = 'Trailered Boat';

    case MooredBoat = 'Moored Boat';

    case Jetski = 'Jetski';

    case Caravan = 'Caravan';

    case CamperTrailer = 'Camper Trailer';

    case MotorHome = 'Motor Home';

    case Other = 'Other';

    public function toAssetType(): Quote\AssetType
    {
        return match ($this) {
            self::Car => Quote\AssetType::MotorVehicle,
            default => Quote\AssetType::LeisureGoods,
        };
    }

    public function toAssetTypeLeisure(): ?Quote\AssetTypeLeisure
    {
        return match ($this) {
            self::RegisteredBike => Quote\AssetTypeLeisure::MotorbikeRoadRegistered,
            self::UnregisteredBike => Quote\AssetTypeLeisure::TrailBikeUnregistered,
            self::TraileredBoat => Quote\AssetTypeLeisure::BoatTrailered,
            self::MooredBoat => Quote\AssetTypeLeisure::BoatMoored,
            self::Jetski => Quote\AssetTypeLeisure::Jetski,
            self::Caravan => Quote\AssetTypeLeisure::Caravan,
            self::CamperTrailer => Quote\AssetTypeLeisure::CamperTrailer,
            self::MotorHome => Quote\AssetTypeLeisure::MotorHome,
            self::Other => Quote\AssetTypeLeisure::OtherLeisure,
            default => null
        };
    }
}
