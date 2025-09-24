<?php

declare(strict_types=1);

namespace App\Enums;

use App\Equifax\Enums\ScoreCardId;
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

    public static function tryFromScoreCardId(?ScoreCardId $scoreCardId): ?self
    {
        return match ($scoreCardId) {
            ScoreCardId::ConsumerCommercialOneScore, ScoreCardId::ConsumerCommercialBehaviouralOneScore => self::One,
            ScoreCardId::ConsumerCommercialComprehensive, ScoreCardId::CommercialConsumerComprehensive => self::Comprehensive,
            ScoreCardId::ConsumerCommercialNegative, ScoreCardId::CommercialConsumerNegative => self::NegativeData,
            ScoreCardId::ConsumerCommercialVeda, ScoreCardId::CommercialConsumerVeda => self::OnePointOne,
            default => null,
        };
    }
}
