<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SmsData extends Data
{
    const DEFAULT_SMS_SENDER = 'Nodifi';

    public function __construct(
        public string $to,
        #[DataCollectionOf(SmsMessageData::class)]
        public DataCollection $messages,
        public string $smsSender,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\SmsMessage>  $smsCollection
     */
    public static function fromSmsMessages(Collection $smsCollection): self
    {
        return new static(
            to: $smsCollection->first()?->recipient?->display_name
                ?: $smsCollection->first()?->individual?->display_name
                ?: $smsCollection->first()?->mobile_number,
            messages: SmsMessageData::collect($smsCollection->values(), DataCollection::class),
            smsSender: $smsCollection->first()?->sms_from_name ?: self::DEFAULT_SMS_SENDER,
        );
    }
}
