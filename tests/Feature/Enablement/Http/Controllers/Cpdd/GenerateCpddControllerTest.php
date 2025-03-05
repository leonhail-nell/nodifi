<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\Cpdd\GenerateCpddController;
use App\Enums\LenderSlug;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\Concerns\MocksForrest;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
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
            'actual_term_months' => 12,
            'actual_monthly_payments' => 1234,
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
            'actual_term_months' => 12,
            'actual_monthly_payments' => 1234,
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

    it('returns error messages when data missing via mycrm', function () {
        Config::set('features.document_data_via_mycrm.enabled', true);
        $this->freezeTime();
        Date::setTestNow('2023-11-01 09:30:11');

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::make([
                'creditLicenseNumber' => '475676',
                'name' => 'Entourage Finance Pty Ltd',
                'companyNumber' => '605295234',
                'businessNumber' => '63605295234',
                'email' => 'damien@entourage.com.au',
                'phone' => '394211651',
                'address' => 'Level 5, 9-11 Cremorne St, Cremorne VIC 3121',
                'idrComplaintsOfficer' => 'LM Broker Services Complaints',
                'idrAddress' => 'GPO Box 5200, Sydney NSW 2001',
                'idrEmail' => 'resolutions@loanmarketgroup.com',
                'idrPhone' => '1800 763 486 (free call)',
                'creditRepresentativeNumber' => '',
                'creditRepCrn' => '',
                'isBrokerCreditRepresentative' => true,
                'orgCreditRepresentativeNumber' => '321321',
                'isOrgCreditRepresentative' => true,
            ]),
        ]);

        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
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
            'mycrm_id' => '123456',
            'email' => '',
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
            ->assertUnprocessable()
            ->assertValidationFields(
                'partnerAddressLine1',
                'partnerAbn',
                'partnerPhone',
                'creditRepCrn',
                'creditRepEmail',
                'creditRepPhone',
                'financeTerm',
                'monthlyRepayment',
            );
    });

    it('requires credit rep crn if the broker is a credit rep via myCRM', function () {
        Config::set('features.document_data_via_mycrm.enabled', true);
        $this->freezeTime();
        Date::setTestNow('2023-11-01 09:30:11');

        Saloon::fake([
            GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
            GetCreditLicenseRequest::class => MockResponse::make([
                'creditLicenseNumber' => '475676',
                'name' => 'Entourage Finance Pty Ltd',
                'companyNumber' => '605295234',
                'businessNumber' => '63605295234',
                'email' => 'damien@entourage.com.au',
                'phone' => '394211651',
                'address' => 'Level 5, 9-11 Cremorne St, Cremorne VIC 3121',
                'idrComplaintsOfficer' => 'LM Broker Services Complaints',
                'idrAddress' => 'GPO Box 5200, Sydney NSW 2001',
                'idrEmail' => 'resolutions@loanmarketgroup.com',
                'idrPhone' => '1800 763 486 (free call)',
                'creditRepresentativeNumber' => '',
                'creditRepCrn' => '',
                'isBrokerCreditRepresentative' => true,
                'orgCreditRepresentativeNumber' => '321321',
                'isOrgCreditRepresentative' => true,
            ]),
        ]);

        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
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
            'mycrm_id' => '123456',
            'email' => '',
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
            ->assertUnprocessable()
            ->assertValidationFields(
                'partnerAddressLine1',
                'partnerAbn',
                'partnerPhone',
                'creditRepCrn',
                'creditRepEmail',
                'creditRepPhone',
                'financeTerm',
                'monthlyRepayment',
            );
    });

    it('returns error message when data missing via salesforce', function () {
        $this->freezeTime();
        Date::setTestNow('2023-11-01 09:30:11');

        $this->mockPartnerLookup('credit_proposal_disclosure', 'LMAF.070572', 'a4F9p00000bYCHgEAO', 'a482e00000044S8AAI');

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
            ->assertUnprocessable()
            ->assertValidationFields(
                'financeTerm',
                'monthlyRepayment',
            );
    });

    it('cannot generate document when monthly payment is not set', function () {
        $this->freezeTime();
        Date::setTestNow('2023-11-01 09:30:11');

        $this->mockPartnerLookup('credit_proposal_disclosure', 'LMAF.070572', 'a4F9p00000bYCHgEAO', 'a482e00000044S8AAI');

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
            'actual_term_months' => 12,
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
            ->assertUnprocessable()
            ->assertValidationFields(
                'monthlyRepayment',
            );
    });
});
