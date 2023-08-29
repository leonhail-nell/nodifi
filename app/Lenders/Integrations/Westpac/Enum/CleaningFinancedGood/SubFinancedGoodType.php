<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\CleaningFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;

enum SubFinancedGoodType: string implements HasLabel, SubFinancedGoodTypeContract
{
    use Labellable;

    case DryCleaning = 'DryCleaning';

    case WashersAndDryers = 'WashersAndDryers';

    case VacuumEquipment = 'VacuumEquipment';

    case WasteBins = 'WasteBins';

    case OtherCleaning = 'OtherCleaning';

    public function label(): string
    {
        return match ($this) {
            self::DryCleaning => 'Dry Cleaning',
            self::WashersAndDryers => 'Washers and Dryers',
            self::VacuumEquipment => 'Vacuum Equipment',
            self::WasteBins => 'Waste Bins',
            self::OtherCleaning => 'Other',
            default => $this->value
        };
    }
}
