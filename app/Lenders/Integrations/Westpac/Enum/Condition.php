<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Condition as ConditionValue;

enum Condition: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case New = 'New';

    case Used = 'Used';

    case Demo = 'Demo';

    public static function map(): array
    {
        return [
            ConditionValue::new()->value => static::New->value,
            ConditionValue::used()->value => static::Used->value,
            ConditionValue::demo()->value => static::Demo->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return ConditionValue::class;
    }
}
