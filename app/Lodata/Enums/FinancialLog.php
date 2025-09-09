<?php

declare(strict_types=1);

namespace App\Lodata\Enums;

use App\Nodifi\Enum\Kinds;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum FinancialLog: string
{
    case OriginationFee = 'Origination Fee';

    case Brokerage = 'Brokerage';

    case AggregatorCommission = 'Aggregator Commission';

    case Redraw = 'Redraw';

    case Trail = 'Trail';

    case Insurance = 'Insurance';

    case ReferralFee = 'Referral Fee';

    case Clawback = 'Clawback';

    public function toNodifi(): Kinds\FinancialLog
    {
        return match ($this) {
            self::OriginationFee => Kinds\FinancialLog::originationFee(),
            self::Brokerage => Kinds\FinancialLog::brokerage(),
            self::AggregatorCommission => Kinds\FinancialLog::aggregatorCommission(),
            self::Redraw => Kinds\FinancialLog::redraw(),
            self::Trail => Kinds\FinancialLog::trail(),
            self::Insurance => Kinds\FinancialLog::insurance(),
            self::ReferralFee => Kinds\FinancialLog::referralFee(),
            self::Clawback => Kinds\FinancialLog::clawback(),
        };
    }
}
