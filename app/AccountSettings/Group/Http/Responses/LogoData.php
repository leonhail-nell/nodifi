<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LogoData extends Data
{
    public function __construct(
        public ?string $light,
        public ?string $dark,
    ) {}
}
