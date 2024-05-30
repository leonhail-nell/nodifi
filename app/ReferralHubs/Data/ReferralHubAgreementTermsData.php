<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data;

use App\Data\Data;
use App\Models\Application\ReferralHubAgreementTerms;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferralHubAgreementTermsData extends Data
{
    public function __construct(
        public readonly string $name,
        public readonly string $content,
    ) {
    }

    public static function fromReferralHubAgreementTerms(
        ReferralHubAgreementTerms $terms,
    ): self {
        return new static(
            name: $terms->name,
            content: $terms->content,
        );
    }
}
