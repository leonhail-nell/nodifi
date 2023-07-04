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
            self::Lockedbag => 'Locked Bag',
            self::Mailbag => 'Mailbag',
            self::POBox => 'PO Box',
            self::PostalMailbag => 'Postal Mailbag',
            self::PrivateBag => 'Private Bag',
            self::RoadSideMailService => 'Roadside Mail Service',
            self::RuralMailbag => 'Rural Mailbag',
            default => $this->value
        };
    }
}
