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
            self::FixturesAndFittings => 'Fixtures and Fittings',
            self::PhotocopierPrinter => 'Photocopier / Printer',
            self::TelephoneSystems => 'Telephone Systems',
            self::OtherOfficeEquipment => 'Other',
            default => $this->value
        };
    }
}
