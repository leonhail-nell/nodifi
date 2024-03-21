<?php

declare(strict_types=1);

namespace App\OpenApi\Enums;

enum DataType: string
{
    case Boolean = 'boolean';

    case Integer = 'integer';

    case Number = 'number';

    case String = 'string';

    case Array = 'array';

    case Object = 'object';

    case Date = 'date';

    public function isPrimitiveType(): bool
    {
        return $this !== self::Object && $this !== self::Array;
    }
}
