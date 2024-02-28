<?php

declare(strict_types=1);

namespace App\Enums\Applications;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum BankruptcyClaimed: string
{
    use TriesFromNull;

    case Never = 'Never';

    case Current = 'Current';

    case Discharged = 'Discharged';

    public function hasBankruptcy(): bool
    {
        return $this !== BankruptcyClaimed::Never;
    }
}
