<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\PaymentPeriod;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\PaymentTerm;

enum RepaymentIn: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case Advance = 'Advance';

    case Arrears = 'Arrears';

    case TwoMonthsInArrears = '2 months in Arrears';

    public static function map(): array
    {
        return [
            PaymentTerm::inAdvance()->value => self::Advance->value,
            PaymentTerm::inArrears()->value => self::Arrears->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return PaymentTerm::class;
    }
}
