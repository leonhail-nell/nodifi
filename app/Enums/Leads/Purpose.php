<?php

declare(strict_types=1);

namespace App\Enums\Leads;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Purpose: string
{
    case AgriculturalMachinery = 'Agricultural Machinery';

    case Bus = 'Bus';

    case CamperTrailer = 'Camper Trailer';

    case Caravan = 'Caravan';

    case ComputerHardware = 'Computer Hardware';

    case Crane = 'Crane';

    case HorseFloat = 'Horse Float';

    case IndustrialPlantLathesEtc = 'Industrial Plant (Lathes etc)';

    case Jetski = 'Jetski';

    case LightTrailer = 'Light Trailer';

    case MarineEngine = 'Marine Engine';

    case MaterialHandlingForkLiftsEtc = 'Material Handling (Fork Lifts etc)';

    case MedicalEquipment = 'Medical Equipment';

    case MooredBoat = 'Moored Boat';

    case MotorbikeRoadRegistered = 'Motorbike (Road Registered)';

    case MotorHome = 'Motor Home';

    case MotorVehicle = 'Motor Vehicle';

    case OfficeEquipment = 'Office Equipment';

    case OtherNotListed = 'Other (Not Listed)';

    case PosSystems = 'POS Systems';

    case PrimeMover = 'Prime Mover';

    case RoadTruck = 'Road Truck';

    case SolarEquipment = 'Solar Equipment';

    case TrailBikeUnregistered = 'Trail Bike (Unregistered)';

    case TrailerTruck = 'Trailer (Truck)';

    case Unsecured = 'Unsecured';

    case Other = 'Other';
}
