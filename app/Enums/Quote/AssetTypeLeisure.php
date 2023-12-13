<?php

declare(strict_types=1);

namespace App\Enums\Quote;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AssetTypeLeisure: string
{
    case MotorbikeRoadRegistered = 'Motorbike - Road Registered';

    case TrailBikeUnregistered = 'TrailBike - Unregistered';

    case BoatTrailered = 'Boat - Trailered';

    // Typo exists to match value in quote API.
    case BoatMoored = 'Boat - Moared';

    case Jetski = 'Jetski';

    case Caravan = 'Caravan';

    case CamperTrailer = 'Camper Trailer';

    case MotorHome = 'Motorhome';

    case OtherLeisure = 'Other Leisure';

    case HorseFloat = 'Horse Float';

    case MarineEngine = 'Marine Engine';

    case LightTrailer = 'Light Trailer';
}
