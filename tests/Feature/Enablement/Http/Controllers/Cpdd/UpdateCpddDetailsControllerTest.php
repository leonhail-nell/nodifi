<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\Cpdd\UpdateCpddDetailsController;
use App\Enums\LenderSlug;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateCpddDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($this->resolveActor('user'))->id,
            ]);

        patchJson(route('api.v2.applications.enablement.cpdd.update', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('returns forbidden when application does not require cpdd', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        patchJson(route('api.v2.applications.enablement.cpdd.update', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();
    });

    it('creates CPDD if no CPDD exists on application', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        patchJson(
            route('api.v2.applications.enablement.cpdd.update', [
                'application' => $application->guid,
            ]),
            [
                'recommendationReason' => 'A really good reason',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'Is a dodgy customer',
                'payingReferralFees' => true,
                'referralPartnerName' => 'Example Partner',
                'referralFeeEstimate' => 100,
                'referralFeeMethod' => ReferralHubFeeType::FlatFee,
                'hasChangingCircumstances' => true,
                'changingCircumstancesDetails' => 'I lost my job :(',
            ]
        )
            ->assertNoContent();

        assertDatabaseHas('credit_proposal_disclosures', [
            'application_id' => $application->id,
            'tmd_client_fit' => false,
            'tmd_client_recommendation_reason' => 'A really good reason',
            'tmd_client_recommendation_reason_other' => 'Is a dodgy customer',
            'referral_payment' => 1,
            'referral_partner_name' => 'Example Partner',
            'referral_fee_estimate' => 100.00,
            'referral_fee_method' => ReferralHubFeeType::FlatFee,
            'has_changing_circumstances' => true,
            'changing_circumstances_details' => 'I lost my job :(',
        ]);
        assertDatabaseCount('credit_proposal_disclosures', 1);
    });

    it('updates cpdd recommendation reason', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->has(CreditProposalDisclosure::factory([
                'lender_id' => $lender = Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'sent_at' => Date::now(),
            ])->current())
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        $application->loan->actualLender()->associate($lender)->save();

        Passport::actingAs($actor);

        patchJson(
            route('api.v2.applications.enablement.cpdd.update', [
                'application' => $application->guid,
            ]),
            [
                'recommendationReason' => 'A really good reason',
                'meetsTargetMarketDetermination' => true,
                'whyCustomerDoesNotMeetTargetMarket' => 'this should not be set',
                'payingReferralFees' => true,
                'referralPartnerName' => 'Example Partner',
                'referralFeeEstimate' => 100,
                'referralFeeMethod' => ReferralHubFeeType::Percentage,
            ]
        )
            ->assertNoContent();

        assertDatabaseHas('credit_proposal_disclosures', [
            'application_id' => $application->id,
            'tmd_client_fit' => true,
            'tmd_client_recommendation_reason' => 'A really good reason',
            'tmd_client_recommendation_reason_other' => null,
            'referral_payment' => 1,
            'referral_fee_estimate' => 100.00,
            'referral_partner_name' => 'Example Partner',
            'referral_fee_method' => ReferralHubFeeType::Percentage,
            'has_changing_circumstances' => null,
            'changing_circumstances_details' => null,
        ]);
        assertDatabaseCount('credit_proposal_disclosures', 1);
    });

    it('updates cpdd referral fee information', function (bool $payFees, ?float $feeAmount, ?string $feeMethod, ?string $partnerName) {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->has(CreditProposalDisclosure::factory([
                'lender_id' => $lender = Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'sent_at' => Date::now(),
            ])->current())
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        $application->loan->actualLender()->associate($lender)->save();

        Passport::actingAs($actor);

        patchJson(
            route('api.v2.applications.enablement.cpdd.update', [
                'application' => $application->guid,
            ]),
            [
                'recommendationReason' => 'A really good reason',
                'meetsTargetMarketDetermination' => true,
                'whyCustomerDoesNotMeetTargetMarket' => null,
                'payingReferralFees' => $payFees,
                'referralPartnerName' => $partnerName,
                'referralFeeEstimate' => $feeAmount ?? 100,
                'referralFeeMethod' => $feeMethod ?? ReferralHubFeeType::FlatFee,
            ]
        )
            ->assertNoContent();

        assertDatabaseHas('credit_proposal_disclosures', [
            'application_id' => $application->id,
            'tmd_client_fit' => true,
            'tmd_client_recommendation_reason' => 'A really good reason',
            'tmd_client_recommendation_reason_other' => null,
            'referral_payment' => $payFees,
            'referral_partner_name' => $partnerName,
            'referral_fee_estimate' => $feeAmount,
            'referral_fee_method' => $feeMethod,
        ]);
        assertDatabaseCount('credit_proposal_disclosures', 1);
    })->with([
        'Flat Fee' => [true, 100.00, ReferralHubFeeType::FlatFee->value, 'Example Partner'],
        'Percentage Fee' => [true, 100.00, ReferralHubFeeType::Percentage->value, 'Example Partner'],
        'No Fees Set' => [false, null, null, null],
    ]);
});
