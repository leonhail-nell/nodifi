<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SmsData extends Data
{
    public function __construct(
        public string $id,
        public ?RecipientData $recipient,
        public ?string $other_recipient,
        #[DataCollectionOf(SmsMessageData::class)]
        public DataCollection $messages,
        public ?string $senderId = 'Nodifi',
    ) {
    }
}
