<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Http\Controllers\Controller;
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
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class UpdateOwnedReferralHubSettingsController extends Controller
{
    #[Operation('Update Owned Referral Hub Settings')]
    #[Tag(ApiGroup::ReferralHubs->value)]
    #[Request(UpdateReferralSettingsRequest::class)]
    #[Response(ReferralHubData::class)]
    public function __invoke(
        UpdateReferralSettingsRequest $request,
        UpdateReferralFee $updateReferralFee,
        UpdateReferralHub $updateReferralHub,
    ) {
        $user = $request->user();
        $referralHub = $user->defaultGroup?->referralHub;

        throw_unless(
            filled($referralHub),
            new AuthorizationException('User does not belong to a referral hub')
        );

        if ($request->filled('rates')) {
            $updateReferralFee(
                user: $user,
                referralHub: $referralHub,
                referralFees: ReferralFeeData::collection(self::getReferralFee($request))
            );
        }

        return ReferralHubData::fromReferralHub(
            $updateReferralHub(
                referralHub: $referralHub,
                user: $user,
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

    private static function getReferralFee(UpdateReferralSettingsRequest $request): Collection
    {
        return collect($request->input('rates'))->map(fn ($referralFee) => new ReferralFeeData(
            loanType: ReferralHubLoanType::from($referralFee['loanType']),
            feeType: $referralHubFeeType = ReferralHubFeeType::from($referralFee['feeType']),
            description: '',
            fees: collect($referralFee['fees'])->map(fn ($fee) => self::resolveFeeData($referralHubFeeType, $fee))
        ));
    }
}
