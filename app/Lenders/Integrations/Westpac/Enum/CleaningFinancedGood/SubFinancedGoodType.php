<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\CleaningFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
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
            static::DryCleaning => 'Dry Cleaning',
            static::WashersAndDryers => 'Washers and Dryers',
            static::VacuumEquipment => 'Vacuum Equipment',
            static::WasteBins => 'Waste Bins',
            static::OtherCleaning => 'Other',
            default => $this->value
        };
    }
}
