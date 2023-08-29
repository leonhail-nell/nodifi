<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MobileComputingFinancedGood;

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

    case SmartPhone = 'SmartPhone';

    case Tablet = 'Tablet';

    case OtherMobileComputing = 'OtherMobileComputing';

    public static function map(): array
    {
        return [
            Purchase::otherEquipment()->value => self::OtherMobileComputing->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::SmartPhone => 'Smart Phone',
            self::Tablet => 'Tablet',
            self::OtherMobileComputing => 'Other',
            default => $this->value
        };
    }
}
