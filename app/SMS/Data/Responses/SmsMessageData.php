<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use App\Models\Application\SmsMessage;
use App\SMS\Enums\SmsStatus;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SmsMessageData extends Data
{
    public function __construct(
        public string $id,
        public string $message,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s T')]
        public CarbonInterface $deliveredAt,
        public SmsStatus $status,
    ) {
    }

    public static function fromSmsMessage(SmsMessage $sms): self
    {
        return new static(
            id: $sms->id,
            message: $sms->message,
            deliveredAt: $sms?->delivered_at ?: $sms->created_at,
            status: $sms->status,
        );
    }
}
