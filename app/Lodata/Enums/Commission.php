<?php

declare(strict_types=1);

namespace App\Lodata\Enums;

use App\Nodifi\Enum\Kinds\Commission as CommissionNodifiKind;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Commission: string
{
    case OriginationFee = 'Origination Fee';

    case Brokerage = 'Brokerage';

    case AggregatorCommission = 'Aggregator Commission';

    case Redraw = 'Redraw';

    case Trail = 'Trail';

    case Insurance = 'Insurance';

    case ReferralFee = 'Referral Fee';

    case Clawback = 'Clawback';

    public function toNodifi(): ?CommissionNodifiKind
    {
        return match (true) {
            self::OriginationFee => CommissionNodifiKind::originationFee(),
            self::Brokerage => CommissionNodifiKind::brokerage(),
            self::AggregatorCommission => CommissionNodifiKind::aggregatorCommission(),
            self::Redraw => CommissionNodifiKind::redraw(),
            self::Trail => CommissionNodifiKind::trail(),
            self::Insurance => CommissionNodifiKind::insurance(),
            self::ReferralFee => CommissionNodifiKind::referralFee(),
            self::Clawback => CommissionNodifiKind::clawback(),
            default => null,
        };
    }
}
