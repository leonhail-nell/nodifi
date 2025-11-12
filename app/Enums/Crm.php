<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Options;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Crm: string
{
    use Options;
    use TriesFromNull;

    case MyCRM = 'mycrm';

    case NodifiCRM = 'nodificrm';

    case PSP = 'psp';

    case NewCRM = 'newcrm';

    public function toLabel(): string
    {
        return match ($this) {
            self::MyCRM => 'MyCRM',
            self::NodifiCRM => 'NodifiCRM',
            self::PSP => 'PSP',
            self::NewCRM => 'NewCRM',
        };
    }
}
