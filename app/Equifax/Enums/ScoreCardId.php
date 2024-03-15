<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Exceptions\ScoreCardException;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ScoreCardId: string
{
    case ConsumerCommercialOneScore = 'ONE_1.0_XY_CR';

    case ConsumerCommercialComprehensive = 'EA_2.0_XY_CR_SCSK';

    case ConsumerCommercialNegative = 'EA_2.0_XY_NR_SCSK';

    case ConsumerCommercialVeda = 'VS_1.1_XY_NR';

    case CommercialConsumerComprehensive = 'CCAI_2.0_YX_CR';

    case CommercialConsumerNegative = 'CCAI_2.0_YX_NR';

    case CommercialConsumerVeda = 'VS_1.1_YX_NR';

    case ConsumerCommercialBehaviouralOneScore = 'ONE_1.0_XY_CR_B2C';

    case ConsumerCommercialBehaviouralComprehensive = 'EM_2.0_XY_CR_B2C';

    /**
     * @return \App\Equifax\Enums\ScoreCardId[]
     */
    public static function fromScoreSeekerRequest(ScoreSeekerFormRequest $request): array
    {
        /** @var \App\Equifax\Enums\FormRequest\ScoreSeekerReportType */
        $reportType = $request->enum('reportType', ScoreSeekerReportType::class);

        /** @var \App\Equifax\Enums\FormRequest\PermissionType */
        $permissionType = $request->enum('permissionType', PermissionType::class);

        return collect($request->scorecardId)
            ->map(fn (string $scorecard) => InterfaceScoreCard::from($scorecard))
            ->map(fn (InterfaceScoreCard $scorecard) => match ($reportType) {
                ScoreSeekerReportType::Behavioural => self::resolveBehaviouralReport($scorecard, $permissionType),
                default => self::resolveWhatIfReport($scorecard, $permissionType),
            })
            ->map(fn (ScoreCardId $id) => $id->value)
            ->toArray();
    }

    public static function resolveBehaviouralReport(InterfaceScoreCard $scorecard, PermissionType $permission): self
    {
        throw_unless(
            $permission === PermissionType::ConsumerCommercial,
            ScoreCardException::invalidBehaviouralReport($scorecard, $permission),
        );

        return match ($scorecard) {
            InterfaceScoreCard::OneScore => self::ConsumerCommercialBehaviouralOneScore,
            InterfaceScoreCard::Comprehensive => self::ConsumerCommercialBehaviouralComprehensive,
        };
    }

    public static function resolveWhatIfReport(InterfaceScoreCard $scorecard, PermissionType $permission): self
    {
        return match ($permission) {
            PermissionType::ConsumerCommercial => self::resolveConsumerCommercialFromScorecard($scorecard),
            PermissionType::CommercialConsumer => self::resolveCommercialConsumerFromScorecard($scorecard),
        };
    }

    public function toInterfaceScoreCard(): InterfaceScoreCard
    {
        return match ($this) {
            self::ConsumerCommercialOneScore => InterfaceScoreCard::OneScore,
            self::ConsumerCommercialComprehensive => InterfaceScoreCard::Comprehensive,
            self::ConsumerCommercialNegative => InterfaceScoreCard::Negative,
            self::ConsumerCommercialVeda => InterfaceScoreCard::Veda,
            self::CommercialConsumerComprehensive => InterfaceScoreCard::Comprehensive,
            self::CommercialConsumerNegative => InterfaceScoreCard::Negative,
            self::CommercialConsumerVeda => InterfaceScoreCard::Veda,
            self::ConsumerCommercialBehaviouralOneScore => InterfaceScoreCard::OneScore,
            default => InterfaceScoreCard::Comprehensive,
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

    protected static function resolveCommercialConsumerFromScorecard(InterfaceScoreCard $scorecard): self
    {
        return match ($scorecard) {
            InterfaceScoreCard::OneScore => self::ConsumerCommercialBehaviouralOneScore,
            InterfaceScoreCard::Comprehensive => self::CommercialConsumerComprehensive,
            InterfaceScoreCard::Negative => self::CommercialConsumerNegative,
            InterfaceScoreCard::Veda => self::CommercialConsumerVeda,
        };
    }
}
