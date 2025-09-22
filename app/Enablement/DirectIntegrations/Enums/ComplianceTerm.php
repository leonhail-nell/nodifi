<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Enums;

use App\Enums\TermSlug;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ComplianceTerm: string
{
    case Bid = 'Bid';

    case Privacy = 'Privacy';

    case PrivacyAndCreditGuideQuote = 'Privacy and Credit Guide Quote';

    public function toTermSlug(): TermSlug
    {
        return match ($this) {
            self::Bid => TermSlug::BidDocumentManuallySigned,
            self::Privacy => TermSlug::PrivacyManuallySigned,
            self::PrivacyAndCreditGuideQuote => TermSlug::PrivacyAndCreditGuideQuoteManuallySigned,
        };
    }
}
