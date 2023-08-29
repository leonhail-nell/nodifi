<?php

declare(strict_types=1);

namespace App\Nodifi\Enum;

use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;
use UnitEnum;

final class NullNodifiable implements Nodifiable
{
    public static function fromNodifi(UnitEnum|BaseEnum|string|null $enum = null): UnitEnum|Enum|null
    {
        return null;
    }

    public static function lenderDefault(): UnitEnum|Enum|null
    {
        return null;
    }

    public static function map(): array
    {
        return [];
    }

    public function nodifiEnum(): string
    {
        return '';
    }

    public function toNodifi(): UnitEnum|Enum|null
    {
        return null;
    }
}
