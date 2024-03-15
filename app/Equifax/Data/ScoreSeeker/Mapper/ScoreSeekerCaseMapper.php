<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\Mapper;

use Illuminate\Support\Str;
use Spatie\LaravelData\Mappers\NameMapper;

class ScoreSeekerCaseMapper implements NameMapper
{
    public function map(int|string $name): string|int
    {
        if (! is_string($name)) {
            return $name;
        }

        return 'scor:'.Str::kebab($name);
    }
}
