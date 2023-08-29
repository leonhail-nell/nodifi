<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds;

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
            Kinds\Loan::individual()->value => self::Individual->value,
            Kinds\Loan::company()->value => self::Company->value,
            Kinds\Loan::trust()->value => self::Trust->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Kinds\Loan::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::IncorporatedUnincorporatedEntity => 'Incorporated / Unincorporated Entity',
            default => $this->value
        };
    }
}
