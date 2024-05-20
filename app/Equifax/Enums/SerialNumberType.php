<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum SerialNumberType: string
{
    case AircraftEngineManufacturersNumber = 'AircraftEngineManufacturersNumber';

    case AircraftNationalityCodeAndRegistrationMark = 'AircraftNationalityCodeAndRegistrationMark';

    case AirframeManufacturersNumber = 'AirframeManufacturersNumber';

    case ChassisNumber = 'ChassisNumber';

    case DesignNumber = 'DesignNumber';

    case HelicopterManufacturersNumber = 'HelicopterManufacturersNumber';

    case Hin = 'HIN';

    case MotorVehicleManufacturersNumber = 'MotorVehicleManufacturersNumber';

    case OfficialNumber = 'OfficialNumber';

    case PatentNumber = 'PatentNumber';

    case PlantBreedersRightNumber = 'PlantBreedersRightNumber';

    case TradeMarkNumber = 'TradeMarkNumber';

    case Unsupported = 'Unsupported';

    case UnknownMotorVehicleIdentifier = 'UnknownMotorVehicleIdentifier';

    case Vin = 'VIN';
}
