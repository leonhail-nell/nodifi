<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\OfficeEquipmentFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase;

enum SubFinancedGoodType: string implements Nodifiable, HasLabel, SubFinancedGoodTypeContract
{
    use Labellable;
    use MapsToLender;

    case FixturesAndFittings = 'FixturesAndFittings';

    case PhotocopierPrinter = 'PhotocopierPrinter';

    case TelephoneSystems = 'TelephoneSystems';

    case OtherOfficeEquipment = 'OtherOfficeEquipment';

    public static function map(): array
    {
        return [
            Purchase::officeEquipmentCopiersEtc()->value => self::OtherOfficeEquipment->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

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
