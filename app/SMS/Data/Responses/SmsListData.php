<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Crm\Individual;
use App\SMS\Enums\SmsStatus;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\PaginatedDataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SmsListData extends Data
{
    const DEFAULT_SMS_SENDER = 'Nodifi';

    public function __construct(
        public string $defaultRecipientId,
        public string $smsSender,
        public bool $hasMessageSending,
        #[DataCollectionOf(SmsData::class)]
        public PaginatedDataCollection $messages,
    ) {}

    /**
     * @param  \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\SMS\Data\Responses\SmsData>  $smsCollection
     */
    public static function fromPaginatedSmsData(Application $application, PaginatedDataCollection $smsCollection): self
    {
        $availableRecipients = $application->people->filter->mobile_phone;

        return new self(
            defaultRecipientId: $application->primaryApplicant()?->id ?: $availableRecipients->first()?->id ?: '',
            smsSender: $application->sms_sender ?: self::DEFAULT_SMS_SENDER,
            hasMessageSending: $application->smsMessages()->where('status', SmsStatus::Sending->value)->exists(),
            messages: $smsCollection,
        );
    }

    /**
     * @param  \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\SMS\Data\Responses\SmsData>  $smsCollection
     */
    public static function fromIndividual(Individual $individual, PaginatedDataCollection $smsCollection): self
    {
        return new self(
            defaultRecipientId: '',
            smsSender: $individual->smsSender ?: self::DEFAULT_SMS_SENDER,
            hasMessageSending: $individual->smsMessages()->where('status', SmsStatus::Sending->value)->exists(),
            messages: $smsCollection,
        );
    }
}
