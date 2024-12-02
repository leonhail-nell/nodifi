<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\Cpdd\GenerateCpddController;
use App\Enums\LenderSlug;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
    WithFaker::class,
    MocksForrest::class,
);

describe(GenerateCpddController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($this->resolveActor('user'))->id,
            ]);

        postJson(route('api.v2.applications.enablement.cpdd.generate-pdf', [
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

        postJson(route('api.v2.applications.enablement.cpdd.generate-pdf', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();
    });

    it('generates cpdd document', function () {
        $this->mockPartnerLookup('credit_proposal_disclosure', 'LMAF.070572', 'a4F9p00000bYCHgEAO', 'a482e00000044S8AAI');
        $this->withoutExceptionHandling();
        $this->freezeTime();

        Date::setTestNow('2023-11-01 09:30:11');

        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
            'can_use_document_data_via_mycrm' => false,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->withCpd()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        $application->owner->update([
            'username' => 'LMAF.070572',
        ]);

        $application->loan->forceFill([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
        ])->save();

        postJson(
            route('api.v2.applications.enablement.cpdd.generate-pdf', [
                'application' => $application->guid,
            ]),
            [
                'recommendationReason' => 'A really good reason',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'A really bad reason',
            ]
        )
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload('CPDD for Jane Smith.pdf');

        assertDatabaseHas('credit_proposal_disclosures', [
            'application_id' => $application->id,
            'why_this_lender' => 'A really good reason',
            'tmd_client_fit' => 0,
            'tmd_client_recommendation_reason_other' => 'A really bad reason',
        ]);
        assertDatabaseCount('credit_proposal_disclosures', 1);
    });

    it('generates cpdd document with referral fees when provided', function () {
        $this->mockPartnerLookup('credit_proposal_disclosure', 'LMAF.070572', 'a4F9p00000bYCHgEAO', 'a482e00000044S8AAI');
        $this->withoutExceptionHandling();
        $this->freezeTime();

        Date::setTestNow('2023-11-01 09:30:11');

        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
            'can_use_document_data_via_mycrm' => false,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->withCpd()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        $application->owner->update([
            'username' => 'LMAF.070572',
        ]);

        $application->loan->forceFill([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
        ])->save();

        postJson(
            route('api.v2.applications.enablement.cpdd.generate-pdf', [
                'application' => $application->guid,
            ]),
            [
                'recommendationReason' => 'A really good reason',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'A really bad reason',
                'payingReferralFees' => true,
                'referralPartnerName' => 'A referral partner',
                'referralFeeEstimate' => '100',
                'referralFeeMethod' => ReferralHubFeeType::FlatFee->value,
            ]
        )
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload('CPDD for Jane Smith.pdf');

        assertDatabaseHas('credit_proposal_disclosures', [
            'application_id' => $application->id,
            'why_this_lender' => 'A really good reason',
            'tmd_client_fit' => 0,
            'tmd_client_recommendation_reason_other' => 'A really bad reason',
            'referral_payment' => 1,
            'referral_partner_name' => 'A referral partner',
            'referral_fee_estimate' => '100',
            'referral_fee_method' => ReferralHubFeeType::FlatFee->value,
        ]);
        assertDatabaseCount('credit_proposal_disclosures', 1);
    });
});
