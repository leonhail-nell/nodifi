<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum EquifaxApplyScorecardId: string
{
    case ConsumerOneScore = 'ONE_1.0_X_CR';

    case ConsumerCommercialOneScore = 'ONE_1.0_XY_CR';

    case ConsumerComprehensive = 'VSA_2.0_X_CR';

    case ConsumerCommercialComprehensive = 'VSA_2.0_XY_CR';

    case ConsumerNegative = 'VSA_2.0_X_NR';

    case ConsumerCommercialNegative = 'VSA_2.0_XY_NR';

    case ConsumerVeda = 'VS_1.1_X_NR';

    case ConsumerCommercialVeda = 'VS_1.1_XY_NR';

    public static function resolvePermissionType(InterfaceScoreCard $scorecard, ConsentAndReport $consentAndReport): self
    {
        return match ($consentAndReport) {
            ConsentAndReport::ConsumerCommercial => self::resolveConsumerCommercialFromScorecard($scorecard),
            ConsentAndReport::Consumer => self::resolveConsumerFromScorecard($scorecard),
        };
    }

    protected static function resolveConsumerCommercialFromScorecard(InterfaceScoreCard $scorecard): self
    {
        return match ($scorecard) {
            InterfaceScoreCard::OneScore => self::ConsumerCommercialOneScore,
            InterfaceScoreCard::Comprehensive => self::ConsumerCommercialComprehensive,
            InterfaceScoreCard::Negative => self::ConsumerCommercialNegative,
            InterfaceScoreCard::Veda => self::ConsumerCommercialVeda,
        };
    }

    protected static function resolveConsumerFromScorecard(InterfaceScoreCard $scorecard): self
    {
        return match ($scorecard) {
            InterfaceScoreCard::OneScore => self::ConsumerOneScore,
            InterfaceScoreCard::Comprehensive => self::ConsumerComprehensive,
            InterfaceScoreCard::Negative => self::ConsumerNegative,
            InterfaceScoreCard::Veda => self::ConsumerVeda,
        };
    }

    public function toInterfaceScoreCard(): InterfaceScoreCard
    {
        return match ($this) {
            self::ConsumerOneScore => InterfaceScoreCard::OneScore,
            self::ConsumerCommercialOneScore => InterfaceScoreCard::OneScore,
            self::ConsumerComprehensive => InterfaceScoreCard::Comprehensive,
            self::ConsumerCommercialComprehensive => InterfaceScoreCard::Comprehensive,
            self::ConsumerNegative => InterfaceScoreCard::Negative,
            self::ConsumerCommercialNegative => InterfaceScoreCard::Negative,
            self::ConsumerVeda => InterfaceScoreCard::Veda,
            default => InterfaceScoreCard::Veda,
        };
    }

    /**
     * @return \App\Equifax\Enums\EquifaxApplyScorecardId[]
     */
    public static function fromCollection(Collection $collection): array
    {
        return collect($collection['scorecardId'])
            ->map(fn (string $scorecard) => InterfaceScoreCard::from($scorecard))
            ->map(fn (InterfaceScoreCard $scorecard) => self::resolvePermissionType(
                $scorecard,
                ConsentAndReport::fromCollection($collection)
            ))
            ->map(fn (EquifaxApplyScorecardId $id) => $id->value)
            ->toArray();
    }
}
