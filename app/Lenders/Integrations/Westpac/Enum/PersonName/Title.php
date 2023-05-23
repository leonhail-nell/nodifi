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
            static::Mr->value => static::Mr,
            static::Mrs->value => static::Mrs,
            static::Ms->value => static::Ms,
            default => null,
        };
    }
}
