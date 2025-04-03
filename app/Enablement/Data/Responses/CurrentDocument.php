<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Enablement\Enums\SmsDocuments;
use App\Models\Application\BrokerAcknowledgement;
use App\Models\Application\PrivacyDisclosure;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CurrentDocument extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly SmsDocuments $type,
        public readonly string $url,
    ) {}

    public static function fromPrivacyDisclosure(PrivacyDisclosure $privacyDisclosure): self
    {
        return new self(
            id: $privacyDisclosure->id,
            type: SmsDocuments::PrivacyAndOrCreditGuideAndQuote,
            url: $privacyDisclosure->short_url,
        );
    }

    public static function fromBrokerAcknowledgement(BrokerAcknowledgement $brokerAcknowledgement): self
    {
        return new self(
            id: $brokerAcknowledgement->id,
            type: SmsDocuments::BrokerAcknowledgement,
            url: $brokerAcknowledgement->short_url,
        );
    }
}
