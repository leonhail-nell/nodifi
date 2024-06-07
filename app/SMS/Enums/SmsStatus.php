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
    case Delivered = 'delivered';

    case FailedToSend = 'failed_to_send';

    case Sending = 'sending';

    case WrongNumber = 'wrong_number';
}
