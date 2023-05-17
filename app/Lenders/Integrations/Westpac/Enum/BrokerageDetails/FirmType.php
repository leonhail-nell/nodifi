<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\BrokerageDetails;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum FirmType: string implements HasLabel
{
    use Labellable;

    case Ltd = 'Ltd';

    case PtyLtd = 'PtyLtd';

    case Individual = 'Individual';

    case UndefinedType = 'UndefinedType';

    public function label(): string
    {
        return match ($this) {
            static::Ltd => 'Limited (Ltd.)',
            static::PtyLtd => 'Proprietary Limited (Pty. Ltd.)',
            static::Individual => 'Individual',
            default => $this->value
        };
    }
}
