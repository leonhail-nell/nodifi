<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Equifax\Enums\FormRequest\PermissionType;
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

    case CommercialNegative = 'CCAI_2.0_Y_NR';

    case CommercialVeda = 'VS_1.1_Y_NR';

    case CommercialConsumerComprehensive = 'CCAI_2.0_YX_CR';

    case CommercialConsumerNegative = 'CCAI_2.0_YX_NR';

    case CommercialConsumerVeda = 'VS_1.1_YX_NR';

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Equifax\Enums\InterfaceScoreCard>  $scorecards
     * @return \App\Equifax\Enums\EquifaxApplyScorecardId[]
     */
    public static function fromScorecardsPermissionTypeAndConsent(
        Collection $scorecards,
        PermissionType $permissionType,
        ConsentAndReport $consentAndReport,
    ): array {
        return match (true) {
            $permissionType === PermissionType::Commercial => [
                self::CommercialConsumerComprehensive->value,
                self::CommercialConsumerNegative->value,
                self::CommercialConsumerVeda->value,
            ],
            $consentAndReport === ConsentAndReport::ConsumerCommercial => $scorecards->map(
                fn (InterfaceScoreCard $scorecard) => $scorecard->toConsumerCommercialId()->value
            )->toArray(),
            default => $scorecards->map(
                fn (InterfaceScoreCard $scorecard) => $scorecard->toConsumerId()->value
            )->toArray(),
        };
    }

    public static function resolvePermissionType(
        InterfaceScoreCard $scorecard,
        ConsentAndReport $consentAndReport,
        PermissionType $permissionType,
    ): self {
        if ($permissionType === PermissionType::Commercial) {
            return self::resolveCommercialConsumerFromScorecard($scorecard);
        }

        return match ($consentAndReport) {
            ConsentAndReport::ConsumerCommercial => self::resolveConsumerCommercialFromScorecard($scorecard),
            default => self::resolveConsumerFromScorecard($scorecard)
        };
    }

    /**
     * @return \App\Equifax\Enums\EquifaxApplyScorecardId[]
     */
    public static function fromCollection(Collection $collection): array
    {
        $permissionType = PermissionType::from($collection['permissionType']);

        $consentAndReport = ConsentAndReport::fromCollection($collection);

        $scorecard = match ($permissionType) {
            PermissionType::Commercial => $consentAndReport->toCommercialScorecard(),
            default => $collection['scorecardId'],
        };

        return collect($scorecard)
            ->map(fn (string $scorecard) => InterfaceScoreCard::from($scorecard))
            ->map(fn (InterfaceScoreCard $scorecard) => self::resolvePermissionType(
                $scorecard,
                $consentAndReport,
                $permissionType
            ))
            ->map(fn (EquifaxApplyScorecardId $id) => $id->value)
            ->toArray();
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

    protected static function resolveCommercialConsumerFromScorecard(InterfaceScoreCard $scorecard): self
    {
        return match ($scorecard) {
            InterfaceScoreCard::Comprehensive => self::CommercialConsumerComprehensive,
            InterfaceScoreCard::Negative => self::CommercialConsumerNegative,
            InterfaceScoreCard::Veda => self::CommercialConsumerVeda,
        };
    }

    protected static function resolveCommercialFromScorecard(InterfaceScoreCard $scorecard): self
    {
        return match ($scorecard) {
            InterfaceScoreCard::Negative => self::CommercialNegative,
            InterfaceScoreCard::Veda => self::CommercialVeda,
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
            self::CommercialNegative => InterfaceScoreCard::Negative,
            self::CommercialVeda => InterfaceScoreCard::Veda,
            self::CommercialConsumerComprehensive => InterfaceScoreCard::Comprehensive,
            self::CommercialConsumerNegative => InterfaceScoreCard::Negative,
            self::CommercialConsumerVeda => InterfaceScoreCard::Veda,
            default => InterfaceScoreCard::Veda,
        };
    }
}
