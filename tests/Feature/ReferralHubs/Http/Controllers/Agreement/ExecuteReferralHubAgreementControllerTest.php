<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreementTerms;
use App\Models\Application\ReferralHubFee;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\ReferralHubs\Http\Controllers\Agreement\ExecuteReferralHubAgreementController;
use App\User;
use Illuminate\Testing\TestResponse;

use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
    ]);

    $group = Group::factory()->withBrokerDetails()->create();

    $group->users()->saveMany([
        $this->user = User::factory()->groupAppManager()->active()->create([
            'default_group_id' => $group->id,
        ]),
    ]);

    $this->resolveActor('group_app_manager')->defaultGroup->update([
        'abn' => '12345678910',
        'state' => AuState::QLD,
        'suburb' => 'Richmond',
        'postcode' => '4101',
        'email' => 'testing@testing.com',
    ]);

    $this->hub = ReferralHub::factory()
        ->open()
        ->has(ReferralHubFee::factory()->businessFunding()->percentage()->withPercentageFees(), 'fees')
        ->has(ReferralHubFee::factory()->commercialAsset()->flatFee()->withFlatFees(), 'fees')
        ->create([
            'loan_types' => [
                ReferralHubLoanType::BusinessFunding,
                ReferralHubLoanType::CommercialAsset,
            ],
        ]);
});

describe(ExecuteReferralHubAgreementController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route(
            name: 'api.v2.referral-hubs.agreement.execute',
            parameters: ['referralHub' => '123456']
        ))->assertUnauthorized();
    });

    it('fails authorization when user is not a principal', function () {
        postJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.execute',
                parameters: [
                    'referralHub' => $this->hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertNotFound();
    });

    it('creates and executes a referral hub agreement', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        postJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.execute',
                parameters: [
                    'referralHub' => $this->hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json('agreement'))->not()->toBeNull());
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('creates related agreement fees', function () {
        ReferralHubAgreementTerms::factory()->available()->create();

        postJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.execute',
                parameters: [
                    'referralHub' => $this->hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json('agreement.fees'))->toHaveCount(2));
    })->skip(
        conditionOrMessage: fn () => config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );
});
