<?php

namespace App\Nodifi\Enum\Contracts;

use App\Nodifi\Enum\Enum;
use Spatie\Enum\Enum as BaseEnum;
use UnitEnum;

interface Nodifiable
{
    public static function fromNodifi(UnitEnum|BaseEnum|string|null $enum = null): UnitEnum|BaseEnum|null;

    public static function lenderDefault(): UnitEnum|BaseEnum|null;

    public static function map(): array;

    /**
     * @return class-string<\App\Nodifi\Enum\Enum|\UnitEnum>
     */
    public function nodifiEnum(): string;

    public function toNodifi(): UnitEnum|Enum|null;
}
