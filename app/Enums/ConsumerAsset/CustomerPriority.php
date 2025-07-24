<?php

declare(strict_types=1);

namespace App\Enums\ConsumerAsset;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CustomerPriority: string
{
    case LowEarlyPayoutFees = 'Low Early Payout Fees';

    case LowestRepayments = 'Lowest Repayments';

    case FastSettlement = 'Fast Settlement';

    case LoanFlexibility = 'Loan Flexibility';

    case MaximumPreapprovalLimit = 'Maximum Pre-Approval Limit';

    public static function fromLixi(?string $priority): ?self
    {
        return match ($priority) {
            'LOWEST_REPAYMENT' => self::LowestRepayments,
            'FAST_APPROVAL' => self::FastSettlement,
            'FLEXIBILITY' => self::LoanFlexibility,
            default => null,
        };
    }
}
