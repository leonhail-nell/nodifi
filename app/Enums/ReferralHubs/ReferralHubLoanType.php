<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

use App\Nodifi\Enum\Values\LoanType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\From;
use ArchTech\Enums\Options;
use ArchTech\Enums\Values;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReferralHubLoanType: string
{
    use From;
    use Options;
    use Values;

    case BusinessFunding = 'Business Funding';

    case CommercialAsset = 'Commercial Asset';

    case ConsumerAsset = 'Consumer Asset';

    case NovatedLease = 'Novated Lease';

    case PersonalLoan = 'Personal Loan';

    public function isFinanceForBusiness(): bool
    {
        return match ($this) {
            self::BusinessFunding => true,
            self::CommercialAsset => true,
            default => false
        };
    }

    public function toLoanType(): LoanType
    {
        return match ($this) {
            self::BusinessFunding => LoanType::assetFinance(),
            self::CommercialAsset => LoanType::assetFinance(),
            self::NovatedLease => LoanType::novatedLease(),
            default => LoanType::unsecured()
        };
    }
}
