<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\PaymentPeriod;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Frequency;

enum PeriodUnit: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case Monthly = 'Monthly';

    case Quarterly = 'Quarterly';

    case HalfYearly = 'HalfYearly';

    case Yearly = 'Yearly';

    case Structured = 'Structured';

    public static function map(): array
    {
        return [
            Frequency::monthly()->value => self::Monthly->value,
            Frequency::quarterly()->value => self::Quarterly->value,
            Frequency::halfYearly()->value => self::HalfYearly->value,
            Frequency::annual()->value => self::Yearly->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Frequency::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::HalfYearly => 'Half-yearly',
            default => $this->value
        };
    }
}
