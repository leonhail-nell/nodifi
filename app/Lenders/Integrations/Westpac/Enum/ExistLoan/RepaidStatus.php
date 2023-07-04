<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\ExistLoan;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum RepaidStatus: string implements HasLabel
{
    use Labellable;

    case Repaid = 'Repaid';

    case ToBeRepaid = 'ToBeRepaid';

    public function label(): string
    {
        return match ($this) {
            self::Repaid => 'Repaid',
            self::ToBeRepaid => 'To Be Repaid',
            default => $this->value
        };
    }
}
