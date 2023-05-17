<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\OfficeEquipmentFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case FixturesAndFittings = 'FixturesAndFittings';

    case PhotocopierPrinter = 'PhotocopierPrinter';

    case TelephoneSystems = 'TelephoneSystems';

    case OtherOfficeEquipment = 'OtherOfficeEquipment';

    public function label(): string
    {
        return match ($this) {
            static::FixturesAndFittings => 'Fixtures and Fittings',
            static::PhotocopierPrinter => 'Photocopier / Printer',
            static::TelephoneSystems => 'Telephone Systems',
            static::OtherOfficeEquipment => 'Other',
            default => $this->value
        };
    }
}
