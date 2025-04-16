<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\Bid\UpdateBidDetailsController;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateBidDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($this->resolveActor('user'))->id,
            ]);

        patchJson(route('api.v2.applications.enablement.bid.update', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('returns forbidden when application does not require bid', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        patchJson(route('api.v2.applications.enablement.bid.update', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();
    });

    it('creates BID if no BID exists on application with empty payload', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        patchJson(route('api.v2.applications.enablement.bid.update', [
            'application' => $application->guid,
        ]))
            ->assertNoContent();

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
        ]);
        assertDatabaseCount('bids', 1);
    });

    it('updates existing bid', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->has(Bid::factory())
            ->owned($actor)
            ->create();

        Passport::actingAs($actor);

        patchJson(route('api.v2.applications.enablement.bid.update', [
            'application' => $application->guid,
        ]),
            [
                'cost' => 'A random cost',
                'customerStatedPriorities' => 'Some priorities',
                'customerStatedNeedsAndObjectives' => 'Some objectives',
                'customerPersonalCircumstances' => 'A personal circumstance',
                'otherRationaleOrComments' => 'Some other comments',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'Other',
                'payingReferralFees' => false,
                'referralPartnerName' => null,
                'referralFeeMethod' => null,
                'referralFeeEstimate' => null,
                'secondaryLenderReason' => 'secondary lender reason',
                'hasChangingCircumstances' => true,
                'changingCircumstancesDetails' => 'Changing job.',
            ]
        )
            ->assertNoContent();

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
            'recommendation_cost' => 'A random cost',
            'recommendation_priorities' => 'Some priorities',
            'recommendation_needs_objectives' => 'Some objectives',
            'recommendation_circumstances' => 'A personal circumstance',
            'recommendation_other' => 'Some other comments',
            'tmd_client_fit' => 'No',
            'tmd_client_recommendation_reason_other' => 'Other',
            'referral_fee_payment' => 0,
            'referral_partner_name' => null,
            'referral_fee_estimate' => null,
            'referral_fee_method' => null,
            'alternative_summary' => 'secondary lender reason',
            'has_changing_circumstances' => true,
            'changing_circumstances_details' => 'Changing job.',
        ]);
        assertDatabaseCount('bids', 1);
    });

    it('updates bid referral fee information', function (?bool $meetsTarget, ?bool $payFees, ?float $feeAmount, ?string $feeMethod, ?string $partnerName) {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->has(Bid::factory())
            ->owned($actor)
            ->create();

        Passport::actingAs($actor);

        patchJson(route('api.v2.applications.enablement.bid.update', [
            'application' => $application->guid,
        ]),
            [
                'cost' => 'A random cost',
                'customerStatedPriorities' => 'Some priorities',
                'customerStatedNeedsAndObjectives' => 'Some objectives',
                'customerPersonalCircumstances' => 'A personal circumstance',
                'otherRationaleOrComments' => 'Some other comments',
                'meetsTargetMarketDetermination' => $meetsTarget,
                'whyCustomerDoesNotMeetTargetMarket' => 'Other',
                'payingReferralFees' => $payFees,
                'referralPartnerName' => $partnerName,
                'referralFeeEstimate' => $feeAmount,
                'referralFeeMethod' => $feeMethod,
                'secondaryLenderReason' => 'secondary lender reason',
            ]
        )
            ->assertNoContent();

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
            'recommendation_cost' => 'A random cost',
            'recommendation_priorities' => 'Some priorities',
            'recommendation_needs_objectives' => 'Some objectives',
            'recommendation_circumstances' => 'A personal circumstance',
            'recommendation_other' => 'Some other comments',
            'tmd_client_fit' => YesNo::fromBooleanValue($meetsTarget)?->value,
            'tmd_client_recommendation_reason_other' => $meetsTarget ? null : 'Other',
            'referral_fee_payment' => $payFees === null ? null : ($payFees ? 1 : 0),
            'referral_partner_name' => $partnerName,
            'referral_fee_estimate' => $feeAmount,
            'referral_fee_method' => $feeMethod,
            'alternative_summary' => 'secondary lender reason',
            'has_changing_circumstances' => null,
            'changing_circumstances_details' => null,
        ]);
        assertDatabaseCount('bids', 1);
    })->with([
        'Flat Fee' => [false, true, 100.00, ReferralHubFeeType::FlatFee->value, 'Example Partner'],
        'Percentage Fee' => [true, true, 100.00, ReferralHubFeeType::Percentage->value, 'Example Partner'],
        'No Fees Set' => [false, false, null, null, null],
        'No Target Market and Fees Set' => [null, null, 100.00, ReferralHubFeeType::FlatFee->value, 'Example Partner'],
    ]);
});
