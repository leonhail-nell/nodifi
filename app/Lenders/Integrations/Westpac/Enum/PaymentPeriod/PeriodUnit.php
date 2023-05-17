<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\PaymentPeriod;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum PeriodUnit: string implements HasLabel
{
    use Labellable;

    case Monthly = 'Monthly';

    case Quarterly = 'Quarterly';

    case HalfYearly = 'HalfYearly';

    case Yearly = 'Yearly';

    case Structured = 'Structured';

    public function label(): string
    {
        return match ($this) {
            static::HalfYearly => 'Half-yearly',
            default => $this->value
        };
    }
}
