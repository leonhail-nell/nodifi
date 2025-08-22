<?php

declare(strict_types=1);

use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubFee;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Http\Controllers\GetOwnedReferralHubController;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetOwnedReferralHubController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.referral-hubs.owned.show'))->assertUnauthorized();
    });

    it('returns the owned referral hub', function () {
        $user = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        $user->userSetting->update([
            'can_execute_referral_hub_agreement' => true,
        ]);

        $hub = ReferralHub::factory()
            ->open()
            ->has(ReferralHubFee::factory([
                'flat_fees' => [
                    new FlatFeeData(
                        minimumNaf: Money::make(10_000),
                        maximumNaf: Money::make(25_000),
                        feePaid: Money::make(250)
                    ),
                    new FlatFeeData(
                        minimumNaf: Money::make(0),
                        maximumNaf: Money::make(10_000),
                        feePaid: Money::make(100)
                    ),
                ],
            ])->flatFee()->consumerAsset(), 'fees')
            ->create(['loan_types' => [
                ReferralHubLoanType::ConsumerAsset,
            ],
                'group_id' => $user->refresh()->default_group_id,
            ]);

        getJson(
            uri: route('api.v2.referral-hubs.owned.show'),
            headers: $this->authenticateAs($user),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('id', $hub->id)
                ->has('fees', 1)
                ->has('fees.0', fn (AssertableJson $json) => $json
                    ->where('loanType', ReferralHubLoanType::ConsumerAsset->value)
                    ->where('feeType', ReferralHubFeeType::FlatFee->value)
                    ->where('description', '$100 to $250')
                    ->has('fees', 2)
                    ->etc()
                )
                ->etc()
            );
    });
});
