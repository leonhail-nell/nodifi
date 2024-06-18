<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\PaginatedDataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SmsListData extends Data
{
    const DEFAULT_SMS_SENDER = 'Nodifi';

    public function __construct(
        public string $smsSender,
        #[DataCollectionOf(SmsData::class)]
        public PaginatedDataCollection $messages,
    ) {
    }

    /**
     * @param \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\Models\Application\SmsMessage>
     */
    public static function fromPaginatedSmsData(Application $application, PaginatedDataCollection $smsCollection): self
    {
        return new static(
            smsSender: $application->sms_sender ?: self::DEFAULT_SMS_SENDER,
            messages: $smsCollection,
        );
    }
}
