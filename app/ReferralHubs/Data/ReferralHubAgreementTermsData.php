<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralHubAgreementTermsData extends Data
{
    public function __construct(
        public readonly string $name,
        public readonly string $content,
    ) {}

    public static function fromReferralHubAgreementTerms(
        string $name,
        string $content,
    ): self {
        return new static(
            name: $name,
            content: $content,
        );
    }
}
