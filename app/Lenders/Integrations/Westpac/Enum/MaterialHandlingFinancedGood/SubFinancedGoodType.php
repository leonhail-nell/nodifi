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
            static::Forklift => 'Forklift',
            static::Crane => 'Crane',
            static::LiftElevator => 'Lift / Elevator',
            static::JackLifting => 'Jack / Lifting',
            static::ScissorLift => 'Scissor Lift',
            static::StorageMaterialsHandlingAndLifting => 'Storage',
            static::TelescopicHandler => 'Telescopic Handler',
            static::OtherMaterialsHandlingAndLifting => 'Other',
            default => $this->value
        };
    }
}
