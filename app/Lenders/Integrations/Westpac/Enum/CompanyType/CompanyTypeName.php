<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\CompanyType;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum CompanyTypeName: string implements HasLabel
{
    use Labellable;

    case Ltd = 'Ltd';

    case PtyLtd = 'PtyLtd';

    case Pty = 'Pty';

    case ForeignCompany = 'ForeignCompany';

    case NL = 'NL';

    public function label(): string
    {
        return match ($this) {
            static::Ltd => 'Limited (Ltd.)',
            static::PtyLtd => 'Proprietary Limited (Pty. Ltd.)',
            static::Pty => 'Proprietary (Pty)',
            static::ForeignCompany => 'Foreign Company',
            static::NL => 'No Liability (NL)',
            default => $this->value
        };
    }
}
