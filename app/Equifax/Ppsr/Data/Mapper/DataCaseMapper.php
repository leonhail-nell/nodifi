<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Data\Mapper;

use Illuminate\Support\Str;
use Spatie\LaravelData\Mappers\NameMapper;

class DataCaseMapper implements NameMapper
{
    public function map(int|string $name): string|int
    {
        if (! is_string($name)) {
            return $name;
        }

        return 'data:'.Str::ucfirst($name);
    }
}
