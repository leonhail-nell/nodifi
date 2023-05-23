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
            StateValue::australianCapitalTerritory()->value => static::ACT->value,
            StateValue::newSouthWales()->value => static::NSW->value,
            StateValue::northernTerritory()->value => static::NT->value,
            StateValue::queensland()->value => static::QLD->value,
            StateValue::southAustralia()->value => static::SA->value,
            StateValue::tasmania()->value => static::TAS->value,
            StateValue::victoria()->value => static::VIC->value,
            StateValue::westernAustralia()->value => static::WA->value,
            StateValue::outsideAustralia()->value => static::Other->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return StateValue::class;
    }

    public function label(): string
    {
        return match ($this) {
            static::NSW => 'NSW',
            static::VIC => 'VIC',
            static::QLD => 'QLD',
            static::WA => 'WA',
            static::SA => 'SA',
            static::TAS => 'TAS',
            static::ACT => 'ACT',
            static::NT => 'NT',
            static::Other => 'Other',
            default => $this->value
        };
    }
}
