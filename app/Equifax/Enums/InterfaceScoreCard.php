<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum InterfaceScoreCard: string
{
    case OneScore = 'One Score';

    case Comprehensive = 'Comprehensive';

    case Negative = 'Negative Data';

    case Veda = 'Veda 1.1';

    public static function fromScoreCardId(ScoreCardId $scoreCardId): self
    {
        return match ($scoreCardId) {
            ScoreCardId::ConsumerCommercialOneScore => self::OneScore,
            ScoreCardId::ConsumerCommercialComprehensive => self::Comprehensive,
            ScoreCardId::ConsumerCommercialNegative => self::Negative,
            ScoreCardId::ConsumerCommercialVeda => self::Veda,
            ScoreCardId::CommercialConsumerComprehensive => self::Comprehensive,
            ScoreCardId::CommercialConsumerNegative => self::Negative,
            ScoreCardId::CommercialConsumerVeda => self::Veda,
            ScoreCardId::ConsumerCommercialBehaviouralOneScore => self::OneScore,
            default => self::Comprehensive,
        };
    }

    public function toConsumerId(): EquifaxApplyScorecardId
    {
        return match ($this) {
            self::OneScore => EquifaxApplyScorecardId::ConsumerOneScore,
            self::Comprehensive => EquifaxApplyScorecardId::ConsumerComprehensive,
            self::Negative => EquifaxApplyScorecardId::ConsumerNegative,
            self::Veda => EquifaxApplyScorecardId::ConsumerVeda,
        };
    }

    public function toConsumerCommercialId(): EquifaxApplyScorecardId
    {
        return match ($this) {
            self::OneScore => EquifaxApplyScorecardId::ConsumerCommercialOneScore,
            self::Comprehensive => EquifaxApplyScorecardId::ConsumerCommercialComprehensive,
            self::Negative => EquifaxApplyScorecardId::ConsumerCommercialNegative,
            self::Veda => EquifaxApplyScorecardId::ConsumerCommercialVeda,
        };
    }
}
