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
            static::SmartPhone => 'Smart Phone',
            static::Tablet => 'Tablet',
            static::OtherMobileComputing => 'Other',
            default => $this->value
        };
    }
}
