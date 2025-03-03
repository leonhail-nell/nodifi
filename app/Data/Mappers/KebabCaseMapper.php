<?php

declare(strict_types=1);

namespace App\Data\Mappers;

use App\Http\Helpers\DataHelpers;
use Spatie\LaravelData\Mappers\NameMapper;

class KebabCaseMapper implements NameMapper
{
    public function map(int|string $name): string|int
    {
        if (! is_string($name)) {
            return $name;
        }

        return DataHelpers::toKebabCase($name);
    }
}
