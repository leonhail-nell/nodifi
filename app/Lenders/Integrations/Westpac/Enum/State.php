<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\State as StateValue;

enum State: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case NSW = 'NSW';

    case VIC = 'VIC';

    case QLD = 'QLD';

    case WA = 'WA';

    case SA = 'SA';

    case TAS = 'TAS';

    case ACT = 'ACT';

    case NT = 'NT';

    case Other = 'Other';

    public static function map(): array
    {
        return [
            StateValue::australianCapitalTerritory()->value => self::ACT->value,
            StateValue::newSouthWales()->value => self::NSW->value,
            StateValue::northernTerritory()->value => self::NT->value,
            StateValue::queensland()->value => self::QLD->value,
            StateValue::southAustralia()->value => self::SA->value,
            StateValue::tasmania()->value => self::TAS->value,
            StateValue::victoria()->value => self::VIC->value,
            StateValue::westernAustralia()->value => self::WA->value,
            StateValue::outsideAustralia()->value => self::Other->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return StateValue::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::NSW => 'NSW',
            self::VIC => 'VIC',
            self::QLD => 'QLD',
            self::WA => 'WA',
            self::SA => 'SA',
            self::TAS => 'TAS',
            self::ACT => 'ACT',
            self::NT => 'NT',
            self::Other => 'Other',
            default => $this->value
        };
    }
}
