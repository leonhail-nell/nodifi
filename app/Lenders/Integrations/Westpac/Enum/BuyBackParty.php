<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum BuyBackParty: string implements HasLabel
{
    use Labellable;

    case Customer = 'Customer';

    case ThirdParty = 'ThirdParty';

    public function label(): string
    {
        return match ($this) {
            static::Customer => 'Customer',
            static::ThirdParty => 'Third Party',
            default => $this->value
        };
    }
}
