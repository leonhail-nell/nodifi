<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum FuelType: string implements HasLabel
{
    use Labellable;

    case Petrol = 'Petrol';

    case Diesel = 'Diesel';

    case LPG = 'LPG';

    public function label(): string
    {
        return match ($this) {
            static::Petrol => 'Petrol',
            static::Diesel => 'Diesel',
            static::LPG => 'LPG',
            default => $this->value
        };
    }
}
