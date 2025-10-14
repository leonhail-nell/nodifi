<?php

declare(strict_types=1);

namespace App\Enums;

use App\Equifax\Enums\EquifaxApplyScorecardId;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CreditScoreType: string
{
    case Comprehensive = 'Comprehensive';

    case NegativeData = 'NegativeData';

    case One = 'One';

    case OnePointOne = '1.1';

    public static function tryFromEquifaxApplyScoreCardId(?EquifaxApplyScorecardId $scoreCardId): ?self
    {
        return match ($scoreCardId) {
            EquifaxApplyScorecardId::ConsumerOneScore,
            EquifaxApplyScorecardId::ConsumerCommercialOneScore => self::One,
            EquifaxApplyScorecardId::ConsumerComprehensive,
            EquifaxApplyScorecardId::CommercialConsumerComprehensive,
            EquifaxApplyScorecardId::ConsumerCommercialComprehensive => self::Comprehensive,
            EquifaxApplyScorecardId::ConsumerNegative,
            EquifaxApplyScorecardId::CommercialConsumerNegative,
            EquifaxApplyScorecardId::CommercialNegative,
            EquifaxApplyScorecardId::ConsumerCommercialNegative => self::NegativeData,
            EquifaxApplyScorecardId::ConsumerVeda,
            EquifaxApplyScorecardId::CommercialConsumerVeda,
            EquifaxApplyScorecardId::CommercialVeda,
            EquifaxApplyScorecardId::ConsumerCommercialVeda => self::OnePointOne,
            null => null,
        };
    }
}
