<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CollateralClass: string
{
    case Account = 'Account';

    case Airframe = 'Airframe';

    case AircraftEngine = 'AircraftEngine';

    case Agriculture = 'Agriculture';

    case AllPapNoExcept = 'AllPapNoExcept';

    case AllPapWithExcept = 'AllPapWithExcept';

    case ChattelPaper = 'ChattelPaper';

    case CircuitLayout = 'CircuitLayout';

    case Copyright = 'Copyright';

    case Crops = 'Crops';

    case Currency = 'Currency';

    case Design = 'Design';

    case DocumentOfTitle = 'DocumentOfTitle';

    case FinancialProperty = 'FinancialProperty';

    case GeneralIntangible = 'GeneralIntangible';

    case Helicopter = 'Helicopter';

    case IntangibleProperty = 'IntangibleProperty';

    case IntellectualProperty = 'IntellectualProperty';

    case IntermediatedSecurity = 'IntermediatedSecurity';

    case InvestmentInstrument = 'InvestmentInstrument';

    case Livestock = 'Livestock';

    case MotorVehicle = 'MotorVehicle';

    case NegotiableInstrument = 'NegotiableInstrument';

    case OtherGoods = 'OtherGoods';

    case Patent = 'Patent';

    case PlantBreedersRight = 'PlantBreedersRight';

    case SmallAircraft = 'SmallAircraft';

    case TradeMark = 'TradeMark';

    case Unsupported = 'Unsupported';

    case Watercraft = 'Watercraft';
}
