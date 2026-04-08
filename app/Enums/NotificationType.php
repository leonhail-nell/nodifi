<?php

declare(strict_types=1);

namespace App\Enums;

use ArchTech\Enums\Options;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum NotificationType: string
{
    use Options;

    case Success = 'success';

    case Error = 'error';

    case Warning = 'warning';

    case Info = 'info';
}
