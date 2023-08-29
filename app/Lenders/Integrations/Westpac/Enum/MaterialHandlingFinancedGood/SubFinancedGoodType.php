<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MaterialHandlingFinancedGood;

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

    case Forklift = 'Forklift';

    case Crane = 'Crane';

    case LiftElevator = 'LiftElevator';

    case JackLifting = 'JackLifting';

    case ScissorLift = 'ScissorLift';

    case StorageMaterialsHandlingAndLifting = 'StorageMaterialsHandlingAndLifting';

    case TelescopicHandler = 'TelescopicHandler';

    case OtherMaterialsHandlingAndLifting = 'OtherMaterialsHandlingAndLifting';

    public static function map(): array
    {
        return [
            Purchase::crane()->value => self::Crane->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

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
