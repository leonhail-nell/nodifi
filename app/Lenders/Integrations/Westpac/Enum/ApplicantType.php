<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum ApplicantType: string implements HasLabel
{
    use Labellable;

    case Individual = 'Individual';

    case Company = 'Company';

    case Trust = 'Trust';

    case IncorporatedUnincorporatedEntity = 'IncorporatedUnincorporatedEntity';

    public function label(): string
    {
        return match ($this) {
            static::IncorporatedUnincorporatedEntity => 'Incorporated / Unincorporated Entity',
            default => $this->value
        };
    }
}
