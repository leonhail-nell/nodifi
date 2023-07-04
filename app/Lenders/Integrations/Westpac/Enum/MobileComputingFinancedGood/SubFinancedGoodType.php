<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MobileComputingFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
{
    use Labellable;

    case SmartPhone = 'SmartPhone';

    case Tablet = 'Tablet';

    case OtherMobileComputing = 'OtherMobileComputing';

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
