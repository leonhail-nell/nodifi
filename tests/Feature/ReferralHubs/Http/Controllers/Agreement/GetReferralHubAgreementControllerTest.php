<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Models\Application\ReferralHubAgreementTerms;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\ReferralHubs\Http\Controllers\Agreement\GetReferralHubAgreementController;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Testing\TestResponse;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
    ]);

    $this->resolveActor('user')->defaultGroup->update([
        'state' => AuState::QLD,
        'suburb' => 'Richmond',
        'postcode' => '4000',
        'email' => 'testing@testing.com',
        'abn' => '12345678910',
    ]);
});

describe(GetReferralHubAgreementController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route(
            name: 'api.v2.referral-hubs.agreement.show',
            parameters: ['referralHub' => '123456']
        ))->assertUnauthorized();
    });

    it('returns terms when no agreement exists', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create();

        $terms = ReferralHubAgreementTerms::factory()
            ->available()
            ->create();

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->assertJsonMissingPath('agreement')
                ->assertJsonPath('terms.name', $terms->name)
            );
    });

    it('returns the agreement', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create();

        $terms = ReferralHubAgreementTerms::factory()
            ->available()
            ->create();

        ReferralHubAgreement::factory()->create([
            'referral_hub_id' => $hub->id,
            'group_id' => $this->resolveActor('user')->defaultGroup->id,
            'referral_hub_agreement_terms_id' => $terms->id,
        ]);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('agreement'))->not->toBeNull());
    });

    it('returns the agreement with fees', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'loan_types' => [
                    ReferralHubLoanType::ConsumerAsset,
                    ReferralHubLoanType::BusinessFunding,
                    ReferralHubLoanType::CommercialAssetCopilotProcessing,
                ],
            ]);

        $terms = ReferralHubAgreementTerms::factory()
            ->available()
            ->create();

        ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory()->businessFunding()->percentage(), 'fees')
            ->has(ReferralHubAgreementFee::factory()->consumerAsset()->flatFee(), 'fees')
            ->has(ReferralHubAgreementFee::factory()->coPilotProcessing()->flatFee(), 'fees')
            ->create([
                'referral_hub_id' => $hub->id,
                'group_id' => $this->resolveActor('user')->defaultGroup->id,
                'referral_hub_agreement_terms_id' => $terms->id,
            ]);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('agreement.fees')
                ->has('agreement.fees.0', fn (AssertableJson $json) => $json
                    ->where('loanType', ReferralHubLoanType::BusinessFunding->value)
                    ->where('feeType', ReferralHubFeeType::Percentage->value)
                    ->where('description', '10.0% up to $10,000')
                    ->has('fees', 1)
                    ->has('fees.0', fn (AssertableJson $json) => $json
                        ->where('amount', 10)
                        ->where('maximum.value', '10000.00')
                        ->where('maximum.currency', '$10,000.00')
                    )
                    ->has('additionalFees', 0)
                )
                ->has('agreement.fees.1', fn (AssertableJson $json) => $json
                    ->where('loanType', ReferralHubLoanType::ConsumerAsset->value)
                    ->where('feeType', ReferralHubFeeType::FlatFee->value)
                    ->where('description', '$100 to $500')
                    ->has('fees', 3)
                    ->has('fees.0', fn (AssertableJson $json) => $json
                        ->where('minimumNaf.value', '0.00')
                        ->where('minimumNaf.currency', '$0.00')
                        ->where('maximumNaf.value', '1000.00')
                        ->where('maximumNaf.currency', '$1,000.00')
                        ->where('feePaid.value', '100.00')
                        ->where('feePaid.currency', '$100.00')
                    )
                    ->has('additionalFees', 0)
                )
                ->has('agreement.fees.2', fn (AssertableJson $json) => $json
                    ->where('loanType', ReferralHubLoanType::CommercialAssetCopilotProcessing->value)
                    ->where('feeType', ReferralHubFeeType::FlatFee->value)
                    ->where('description', '$100 to $500')
                    ->has('fees', 3)
                    ->has('fees.0', fn (AssertableJson $json) => $json
                        ->where('minimumNaf.value', '0.00')
                        ->where('minimumNaf.currency', '$0.00')
                        ->where('maximumNaf.value', '1000.00')
                        ->where('maximumNaf.currency', '$1,000.00')
                        ->where('feePaid.value', '100.00')
                        ->where('feePaid.currency', '$100.00')
                    )
                    ->has('additionalFees', 3)
                )
                ->etc()
            )
            ->tap(fn (TestResponse $response) => expect($response->json('agreement'))->not->toBeNull());
    });

    it('returns the agreement terms with hub specific terms', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create();

        ReferralHubAgreementTerms::factory()
            ->available()
            ->forHub($hub)
            ->create([
                'content' => 'Hub specific terms',
            ]);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('terms.content'))->toBe('Hub specific terms'));
    });

    it('when no hub specific terms exist return the default terms', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->create();

        ReferralHubAgreementTerms::factory()
            ->available()
            ->create([
                'content' => 'Default terms',
            ]);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.agreement.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('terms.content'))->toBe('Default terms'));
    });
});
