<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

use App\Models\Application\ReferralHubAgreement;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReferralHubAgreementStatus: string
{
    case AgreementActive = 'Agreement Active';

    case AgreementPending = 'Agreement Pending';

    case AgreementTerminated = 'Agreement Terminated';

    public static function fromReferralHubAgreement(?ReferralHubAgreement $referralHubAgreement): self
    {
        return match (true) {
            filled($referralHubAgreement->terminated_at) => self::AgreementTerminated,
            filled($referralHubAgreement->executed_at) => self::AgreementActive,
            default => self::AgreementPending
        };
    }
}
