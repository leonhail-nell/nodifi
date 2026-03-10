<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data\ReferralFees;

use App\Data\Data;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Models\Application\ReferralHubFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\Responses\ReferralFees\AdditionalFeeData;
use App\ReferralHubs\Data\Responses\ReferralFees as Responses;
use App\ReferralHubs\Http\Requests\UpdateReferralHubAgreementRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptType;

#[TypeScript]
class ReferralFeeData extends Data
{
    public function __construct(
        public readonly ReferralHubLoanType $loanType,
        public readonly ReferralHubFeeType $feeType,
        public readonly string $description,
        #[TypeScriptType('(\App\ReferralHubs\Data\Responses\ReferralFees\FlatFeeData|\App\ReferralHubs\Data\Responses\ReferralFees\PercentageFeeData)[]')]
        public readonly array $fees,
        /** @var \Illuminate\Support\Collection<\App\ReferralHubs\Data\Responses\ReferralFees\AdditionalFeeData> $additionalFees */
        public readonly Collection $additionalFees = new Collection(),
    ) {}

    public static function fromReferralHub(ReferralHub $referralHub): Collection
    {
        return $referralHub->fees
            ->filter(fn (ReferralHubFee $fee) => $referralHub->loan_types?->contains($fee->loan_type) ?: false)
            ->map(static::fromFee(...))
            ->values();
    }

    public static function fromReferralHubAgreement(ReferralHubAgreement $agreement): Collection
    {
        return $agreement->fees
            ->filter(fn (ReferralHubAgreementFee $fee) => $agreement->referralHub->loan_types?->contains($fee->loan_type) ?: false)
            ->map(static::fromFee(...))
            ->values();
    }

    public static function fromUpdateReferralHubAgreementRequest(UpdateReferralHubAgreementRequest $request): Collection
    {
        return $request->collect('rates')->map(fn (array $rate) => new static(
            loanType: ReferralHubLoanType::from($rate['loanType']),
            feeType: $feeType = ReferralHubFeeType::from($rate['feeType']),
            description: '',
            fees: collect($rate['fees'])->map(fn ($fee) => self::formatFeesArray($feeType, $fee))->all(),
        ));
    }

    public static function fromFee(ReferralHubFee|ReferralHubAgreementFee $fee): static
    {
        return new static(
            loanType: $fee->loan_type,
            feeType: $fee->fee_type,
            description: static::describeFee($fee),
            fees: static::formatFees($fee->fees),
            additionalFees: $fee
                ->loan_type
                ->getDefaultAdditionalFees()
                ->map(AdditionalFeeData::fromAdditionalFeeType(...)),
        );
    }

    private static function formatFees(?DataCollection $fees): array
    {
        if (is_null($fees)) {
            return [];
        }

        return $fees->toCollection()
            ->map(fn (FlatFeeData|PercentageFeeData $fee) => match (true) {
                $fee instanceof FlatFeeData => Responses\FlatFeeData::fromFlatFee($fee),
                $fee instanceof PercentageFeeData => Responses\PercentageFeeData::fromPercentageFee($fee),
            })
            ->values()
            ->all();
    }

    private static function describeFee(ReferralHubFee|ReferralHubAgreementFee $fee): string
    {
        return match (true) {
            is_null($fee->fees), $fee->fees->toCollection()->isEmpty() => '',
            $fee->fee_type === ReferralHubFeeType::FlatFee => static::describeFlatFee($fee->fees),
            $fee->fee_type === ReferralHubFeeType::Percentage => static::describePercentage($fee->fees),
        };
    }

    private static function describeFlatFee(DataCollection $fees): string
    {
        /** @var \Illuminate\Support\Collection<\App\ReferralHubs\Data\ReferralFees\FlatFeeData> */
        $fees = $fees->toCollection();

        [$minFeePaid, $maxFeePaid] = [$fees->min('feePaid'), $fees->max('feePaid')];

        if ($minFeePaid->isEqualTo($maxFeePaid)) {
            return $minFeePaid->toDollars(allowWholeNumber: true);
        }

        return vsprintf('%s to %s', [
            $minFeePaid->toDollars(allowWholeNumber: true),
            $maxFeePaid->toDollars(allowWholeNumber: true),
        ]);
    }

    private static function describePercentage(DataCollection $fees): string
    {
        /** @var \App\ReferralHubs\Data\ReferralFees\PercentageFeeData */
        $fees = $fees->first();

        if (is_null($fees->maximum)) {
            return sprintf('%.1f%%', $fees->amount);
        }

        return vsprintf('%.1f%% up to %s', [
            $fees->amount,
            $fees->maximum->toDollars(allowWholeNumber: true),
        ]);
    }

    private static function formatFeesArray(ReferralHubFeeType $referralHubFeeType, array $fee): FlatFeeData|PercentageFeeData
    {
        return match ($referralHubFeeType) {
            ReferralHubFeeType::FlatFee => new FlatFeeData(
                minimumNaf: Money::make($fee['minimumNaf']),
                feePaid: Money::make($fee['feePaid']),
                maximumNaf: Money::makeWhen(Arr::get($fee, 'maximumNaf')),
            ),
            ReferralHubFeeType::Percentage => new PercentageFeeData(
                amount: Money::make($fee['amount'])->toFloat(),
                maximum: Money::makeWhen(Arr::get($fee, 'maximum')),
            )
        };
    }
}
