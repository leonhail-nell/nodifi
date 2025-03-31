<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\BrokerAcknowledgement;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BrokerAcknowledgementData extends Data
{
    public function __construct(
        public ?string $lender,
        public ?string $businessName,
        public string $name,
        public string $email,
        public string $mobile,
        public string $status,
        public bool $isSigned,
        public ?DateTimeImmutable $sentAt,
        public ?DateTimeImmutable $signedAt,
    ) {}

    public static function fromBrokerAcknowledgement(BrokerAcknowledgement $brokerAcknowledgement): self
    {
        return new self(
            lender: $brokerAcknowledgement->lender,
            businessName: $brokerAcknowledgement->business_name,
            name: $brokerAcknowledgement->name ?: '',
            email: $brokerAcknowledgement->email ?: '',
            mobile: $brokerAcknowledgement->phone ?: '',
            status: $brokerAcknowledgement->status->name ?? '',
            isSigned: $brokerAcknowledgement->isSigned(),
            sentAt: $brokerAcknowledgement->sent_at,
            signedAt: $brokerAcknowledgement->signed_at,
        );
    }
}
