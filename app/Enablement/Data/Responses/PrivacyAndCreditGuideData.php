<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\PrivacyDisclosure;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PrivacyAndCreditGuideData extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public string $mobile,
        public string $status,
        public bool $isSigned,
        public ?DateTimeImmutable $sentAt,
        public ?DateTimeImmutable $signedAt,
    ) {}

    public static function fromPrivacyDisclosure(PrivacyDisclosure $privacyDisclosure): self
    {
        return new self(
            name: $privacyDisclosure->recipient?->name ?: '',
            email: $privacyDisclosure->recipient?->email ?: '',
            mobile: $privacyDisclosure->recipient?->mobile_phone ?: '',
            status: $privacyDisclosure->status->name,
            isSigned: $privacyDisclosure->isSigned(),
            sentAt: $privacyDisclosure->sent_at,
            signedAt: $privacyDisclosure->signed_at,
        );
    }
}
