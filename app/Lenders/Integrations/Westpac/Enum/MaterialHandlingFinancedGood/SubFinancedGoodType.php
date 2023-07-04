<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MaterialHandlingFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case Forklift = 'Forklift';

    case Crane = 'Crane';

    case LiftElevator = 'LiftElevator';

    case JackLifting = 'JackLifting';

    case ScissorLift = 'ScissorLift';

    case StorageMaterialsHandlingAndLifting = 'StorageMaterialsHandlingAndLifting';

    case TelescopicHandler = 'TelescopicHandler';

    case OtherMaterialsHandlingAndLifting = 'OtherMaterialsHandlingAndLifting';

    public function label(): string
    {
        return match ($this) {
            self::Forklift => 'Forklift',
            self::Crane => 'Crane',
            self::LiftElevator => 'Lift / Elevator',
            self::JackLifting => 'Jack / Lifting',
            self::ScissorLift => 'Scissor Lift',
            self::StorageMaterialsHandlingAndLifting => 'Storage',
            self::TelescopicHandler => 'Telescopic Handler',
            self::OtherMaterialsHandlingAndLifting => 'Other',
            default => $this->value
        };
    }
}
