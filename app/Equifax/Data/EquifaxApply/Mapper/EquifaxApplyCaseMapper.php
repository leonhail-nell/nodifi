<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply\Mapper;

use Illuminate\Support\Str;
use Spatie\LaravelData\Mappers\NameMapper;

class EquifaxApplyCaseMapper implements NameMapper
{
    public function map(int|string $name): string|int
    {
        if (! is_string($name)) {
            return $name;
        }

        return 'ved:'.Str::kebab($name);
    }
}
