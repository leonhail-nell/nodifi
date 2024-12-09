<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Mapper;

use Illuminate\Support\Str;
use Spatie\LaravelData\Mappers\NameMapper;

class CompanyFileCurrentCaseMapper implements NameMapper
{
    public function map(int|string $name): string|int
    {
        if (! is_string($name)) {
            return $name;
        }

        return 'cfc:'.Str::kebab($name);
    }
}
