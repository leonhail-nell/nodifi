<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Options;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReferralHubLoanType: string
{
    use Options;

    case CommercialLending = 'Commercial Lending';

    case CommercialSecured = 'Commercial Secured';

    case CommercialUnsecured = 'Commercial Unsecured';

    case ConsumerSecured = 'Consumer Secured';

    case ConsumerUnsecured = 'Consumer Unsecured';
}
