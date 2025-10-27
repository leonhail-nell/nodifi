<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Enums;

use App\Enums\TermSlug;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ComplianceTerm: string
{
    case Bid = 'Bid';

    case Privacy = 'Privacy';

    case PrivacyAndCreditGuideQuote = 'Privacy and Credit Guide Quote';

    /**
     * @return \Illuminate\Support\Collection<array-key, covariant self>
     */
    public function termsToUpdate(bool $accepted): Collection
    {
        return collect(match ([$this, $accepted]) {
            [self::Privacy, false],
            [self::PrivacyAndCreditGuideQuote, false],
            [self::PrivacyAndCreditGuideQuote, true], => [self::Privacy, self::PrivacyAndCreditGuideQuote],
            default => [$this],
        });
    }

    public function toTermSlug(): TermSlug
    {
        return match ($this) {
            self::Bid => TermSlug::BidDocumentManuallySigned,
            self::Privacy => TermSlug::PrivacyManuallySigned,
            self::PrivacyAndCreditGuideQuote => TermSlug::PrivacyAndCreditGuideQuoteManuallySigned,
        };
    }
}
