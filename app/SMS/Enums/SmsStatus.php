<?php

declare(strict_types=1);

namespace App\SMS\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum SmsStatus: string
{
    case Delivered = 'Delivered';

    case FailedToSend = 'Failed to Send';

    case NoCredits = 'No Credits';

    case Sending = 'Sending';

    case Sent = 'Sent';

    case WrongNumber = 'Wrong Number';
}
