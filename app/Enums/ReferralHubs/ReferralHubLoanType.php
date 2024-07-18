<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Options;
use ArchTech\Enums\Values;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReferralHubLoanType: string
{
    use Options;
    use Values;

    case BusinessFunding = 'Business Funding';

    case CommercialAsset = 'Commercial Asset';

    case ConsumerAsset = 'Consumer Asset';

    case NovatedLease = 'Novated Lease';

    case PersonalLoan = 'Personal Loan';
}
