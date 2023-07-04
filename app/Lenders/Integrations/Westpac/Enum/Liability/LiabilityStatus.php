<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Liability;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum LiabilityStatus: string implements HasLabel
{
    use Labellable;

    case Ongoing = 'Ongoing';

    case ToBeCleared = 'ToBeCleared';

    public function label(): string
    {
        return match ($this) {
            self::Ongoing => 'Ongoing',
            self::ToBeCleared => 'To be cleared',
            default => $this->value
        };
    }
}
