<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\PersonName;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Models\Application\Person;

enum Title: string implements HasLabel
{
    use Labellable;

    case Mr = 'Mr';

    case Mrs = 'Mrs';

    case Miss = 'Miss';

    case Ms = 'Ms';

    case Dr = 'Dr';

    case Prof = 'Prof';

    case Rev = 'Rev';

    public static function fromPerson(Person $person): ?self
    {
        return match ($person->title) {
            self::Mr->value => self::Mr,
            self::Mrs->value => self::Mrs,
            self::Ms->value => self::Ms,
            default => null,
        };
    }
}
