<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Loan;

enum ApplicantType: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case Individual = 'Individual';

    case Company = 'Company';

    case Trust = 'Trust';

    case IncorporatedUnincorporatedEntity = 'IncorporatedUnincorporatedEntity';

    public static function map(): array
    {
        return [
            Loan::company()->value => static::Company->value,
            Loan::trust()->value => static::Trust->value,
            Loan::individual()->value => static::Individual->value,
            Loan::soleTrader()->value => static::Individual->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Loan::class;
    }

    public function label(): string
    {
        return match ($this) {
            static::IncorporatedUnincorporatedEntity => 'Incorporated / Unincorporated Entity',
            default => $this->value
        };
    }
}
