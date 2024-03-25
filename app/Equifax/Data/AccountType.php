<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;

abstract class AccountType extends Data
{
    abstract public static function fromString(string $string);
}
