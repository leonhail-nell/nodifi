<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum PoBoxType: string implements HasLabel
{
    use Labellable;

    case Freepost = 'Freepost';

    case Lockedbag = 'Lockedbag';

    case Mailbag = 'Mailbag';

    case POBox = 'POBox';

    case PostalMailbag = 'PostalMailbag';

    case PrivateBag = 'PrivateBag';

    case RoadSideMailService = 'RoadSideMailService';

    case RuralMailbag = 'RuralMailbag';

    public function label(): string
    {
        return match ($this) {
            static::Lockedbag => 'Locked Bag',
            static::Mailbag => 'Mailbag',
            static::POBox => 'PO Box',
            static::PostalMailbag => 'Postal Mailbag',
            static::PrivateBag => 'Private Bag',
            static::RoadSideMailService => 'Roadside Mail Service',
            static::RuralMailbag => 'Rural Mailbag',
            default => $this->value
        };
    }
}
