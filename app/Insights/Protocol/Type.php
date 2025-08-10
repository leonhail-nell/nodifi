<?php

declare(strict_types=1);

namespace App\Insights\Protocol;

enum Type: string
{
    case MessageStart = 'start';

    case TextStart = 'text-start';

    case TextDelta = 'text-delta';

    case TextEnd = 'text-end';

    case MessageFinish = 'finish';

    case Terminate = 'terminate';
}
