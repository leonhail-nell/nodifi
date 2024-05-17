<?php

declare(strict_types=1);

namespace App\Nodifi\BrokerBible\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\Values;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ApplicationType: string
{
    use Values;

    case BusinessFunding = 'Business Funding';

    case CommercialAsset = 'Commercial Asset';

    case CommercialLending = 'Commercial Lending';

    case ConsumerAsset = 'Consumer Asset';

    case NoDoc = 'No Doc';

    case PersonalLoan = 'Personal Loan';
}
