<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\Nodifi\Money\Money;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\UpdateReferralFee;
use App\ReferralHubs\Actions\UpdateReferralHub;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use App\ReferralHubs\Data\ReferralFees\ReferralFeeData;
use App\ReferralHubs\Data\ReferralHubData;
use App\ReferralHubs\Http\Requests\UpdateReferralSettingsRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class UpdateReferralHubSettingsController extends Controller
{
    #[Operation('Update Referral Hub Settings')]
    #[Tag(ApiGroup::ReferralHubs->value)]
    #[Request(UpdateReferralSettingsRequest::class)]
    #[Response(ReferralHubData::class)]
    public function __invoke(
        UpdateReferralSettingsRequest $request,
        ReferralHub $referralHub,
        UpdateReferralFee $updateReferralFee,
        UpdateReferralHub $updateReferralHub,
    ) {
        if (filled($request->input('rates'))) {
            $updateReferralFee(
                referralHub: $referralHub,
                user: $request->user(),
                referralFees: ReferralFeeData::collection(self::getReferralfee($request))
            );
        }

        return ReferralHubData::fromReferralHub(
            $updateReferralHub(
                referralHub: $referralHub,
                user: $request->user(),
                description: $referralHub->description,
                phone: $referralHub->phone,
                email: $referralHub->email,
                available: $request->boolean('available', $referralHub->available),
            )
        );
    }

    private static function resolveFeeData(ReferralHubFeeType $referralHubFeeType, array $fee): FlatFeeData|PercentageFeeData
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

    private static function getReferralfee(UpdateReferralSettingsRequest $request): Collection
    {
        return collect($request->input('rates'))->map(fn ($referralFee) => new ReferralFeeData(
            loanType: ReferralHubLoanType::from($referralFee['loanType']),
            feeType: $referralHubFeeType = ReferralHubFeeType::from($referralFee['feeType']),
            description: '',
            fees: collect($referralFee['fees'])->map(fn ($fee) => self::resolveFeeData($referralHubFeeType, $fee))
        ));
    }
}
