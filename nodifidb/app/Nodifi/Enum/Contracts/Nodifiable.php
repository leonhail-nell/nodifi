<?php

namespace App\Nodifi\Enum\Contracts;

use App\Nodifi\Enum\Enum;
use Spatie\Enum\Enum as BaseEnum;

interface Nodifiable
{
    /**
     * @param  \App\Nodifi\Enum\Enum|string|null  $enum
     */
    public static function fromNodifi($enum = null): ?BaseEnum;

    public static function lenderDefault(): ?BaseEnum;

    public static function map(): array;

    /**
     * @return class-string<\App\Nodifi\Enum\Enum>
     */
    public function nodifiEnum(): string;

    public function toNodifi(): ?Enum;
}
