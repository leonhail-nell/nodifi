<?php

declare(strict_types=1);

namespace App\Lodata\Enums;

use App\Nodifi\Enum\Kinds\FinancialLog as FinancialLogNodifiKind;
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

    public function toNodifi(): ?FinancialLogNodifiKind
    {
        return match (true) {
            self::OriginationFee => FinancialLogNodifiKind::originationFee(),
            self::Brokerage => FinancialLogNodifiKind::brokerage(),
            self::AggregatorCommission => FinancialLogNodifiKind::aggregatorCommission(),
            self::Redraw => FinancialLogNodifiKind::redraw(),
            self::Trail => FinancialLogNodifiKind::trail(),
            self::Insurance => FinancialLogNodifiKind::insurance(),
            self::ReferralFee => FinancialLogNodifiKind::referralFee(),
            self::Clawback => FinancialLogNodifiKind::clawback(),
            default => null,
        };
    }
}
