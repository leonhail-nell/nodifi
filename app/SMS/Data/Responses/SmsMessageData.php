<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use App\SMS\Enums\SmsStatus;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SmsMessageData extends Data
{
    public function __construct(
        public string $message,
        public string $deliveredAt,
        public SmsStatus $status,
    ) {
    }
}
