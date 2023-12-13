<?php

declare(strict_types=1);

namespace App\Enums\Quote;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AssetTypeOtherEquipment: string
{
    case ComputerHardware = 'Computer Hardware';

    case IndustrialPlantLathesEtc = 'Industrial Plant - Lathes, Presses, etc';

    case MaterialHandlingForkLiftsEtc = 'Material Handling - Fork Lifts, Scissor Lifts, etc';

    case MedicalEquipment = 'Medical Equipment';

    case OfficeEquipmentCopiersEtc = 'Office Equipment - Copiers, Printers, etc';

    case OtherNotListed = 'Other - Not Listed';

    case POSSystems = 'POS systems';

    case SolarEquipment = 'Solar Equipment';
}
