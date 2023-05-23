<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Gender;

enum Sex: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case Male = 'Male';

    case Female = 'Female';

    public static function map(): array
    {
        return [
            Gender::male()->value => static::Male->value,
            Gender::female()->value => static::Female->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Gender::class;
    }
}
