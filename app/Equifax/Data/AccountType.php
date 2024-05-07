<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
abstract class AccountType extends Data
{
    abstract public static function fromString(string $string);
}
