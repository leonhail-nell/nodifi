<?php

declare(strict_types=1);

namespace App\Equifax\BeneficialOwner\Mapper;

use Illuminate\Support\Str;
use Spatie\LaravelData\Mappers\NameMapper;

class BeneficialOwnerCaseMapper implements NameMapper
{
    public function map(int|string $name): string|int
    {
        if (! is_string($name)) {
            return $name;
        }

        return 'com:'.Str::kebab($name);
    }
}
