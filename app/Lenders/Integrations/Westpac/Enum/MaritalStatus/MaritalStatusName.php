<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\MaritalStatus;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\MaritalStatus;

enum MaritalStatusName: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case Single = 'Single';

    case Married = 'Married';

    case DeFacto = 'DeFacto';

    case Separated = 'Separated';

    case Divorced = 'Divorced';

    case Widowed = 'Widowed';

    public static function map(): array
    {
        return [
            MaritalStatus::married()->value => static::Married->value,
            MaritalStatus::single()->value => static::Single->value,
            MaritalStatus::deFacto()->value => static::DeFacto->value,
            MaritalStatus::separated()->value => static::Separated->value,
            MaritalStatus::divorced()->value => static::Divorced->value,
            MaritalStatus::widowed()->value => static::Widowed->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return MaritalStatus::class;
    }
}
