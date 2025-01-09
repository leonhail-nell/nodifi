<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubFeeType;
use App\Enums\ReferralHubs\ReferralHubLoanType;

use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreement;
use App\Models\Application\ReferralHubAgreementFee;
use App\Models\Application\ReferralHubAgreementTerms;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\ReferralHubs\Http\Controllers\UpdateOwnedReferralHubAgreementController;
use App\ReferralHubs\Mail\TerminateReferralHubAgreement as TerminateOwnedReferralHubAgreementMailable;
use App\ReferralHubs\Mail\UpdatedReferralHubAgreement as SendUpdatedReferralHubAgreementMailable;
use App\User;
use Illuminate\Testing\TestResponse;

use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

beforeEach(function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
        GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license_afx_agreements'),
    ]);
});

describe(UpdateOwnedReferralHubAgreementController::class, function () {
    beforeEach(function () {
        $this->agreementUser = tap(User::factory()
            ->referralAgreementExecutor()
            ->withDefaultGroup()
            ->active()
            ->create(), function (User $user) {
                $user->defaultGroup->update([
                    'state' => AuState::QLD,
                    'suburb' => 'Richmond',
                    'postcode' => '4000',
                    'abn' => '1234567890',
                    'email' => 'testing@test.com',
                ]);
            });

        $this->referralHub = ReferralHub::factory()
            ->open()
            ->withLoanType(ReferralHubLoanType::ConsumerAsset)
            ->create();

        $this->hubAppManager = User::factory()
            ->groupAppManager()
            ->referralAgreementExecutor()
            ->hasAttached($this->referralHub->group)
            ->active()
            ->create([
                'default_group_id' => $this->referralHub->group_id,
            ]);

        ReferralHubAgreementTerms::factory()->available()->create();

        $this->agreement = ReferralHubAgreement::factory()
            ->has(ReferralHubAgreementFee::factory()->businessFunding()->percentage(), 'fees')
            ->has(ReferralHubAgreementFee::factory()->commercialAsset()->flatFee(), 'fees')
            ->for($this->agreementUser->defaultGroup)
            ->for($this->referralHub)
            ->create();
    });

    it('authenticates the endpoint', function () {
        patchJson(route(
            name: 'api.v2.referral-hubs.owned.agreements.update',
            parameters: ['referralHubAgreement' => $this->agreement->id]
        ))->assertUnauthorized();
    });

    it('can update owned referral hub agreement with fees', function () {
        patchJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.update',
                parameters: ['referralHubAgreement' => $this->agreement->id]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::ConsumerAsset,
                        'feeType' => ReferralHubFeeType::FlatFee,
                        'fees' => [
                            [
                                'minimumNaf' => '900',
                                'maximumNaf' => '4000',
                                'feePaid' => '200',
                            ],
                        ],
                    ],
                ],
            ],
            headers: $this->authenticateAs($this->hubAppManager),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($agreement = $response->json()['agreement'])
                ->fees->toHaveCount(1)
                ->fees->{0}->loanType->toBe(ReferralHubLoanType::ConsumerAsset->value)
                ->fees->{0}->feeType->toBe(ReferralHubFeeType::FlatFee->value)
                ->fees->{0}->fees->{0}->minimumNaf->value->toBe('900.00')
                ->fees->{0}->fees->{0}->feePaid->value->toBe('200.00')
                ->fees->{0}->fees->{0}->maximumNaf->value->toBe('4000.00')
            );
    });

    it('will require the missing fields if fee type is percentage', function () {
        patchJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.update',
                parameters: ['referralHubAgreement' => $this->agreement->id]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::PersonalLoan,
                        'feeType' => ReferralHubFeeType::Percentage,
                        'fees' => [[]],
                    ],
                ],
            ],
            headers: $this->authenticateAs($this->hubAppManager),
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'rates.0.fees.0.amount',
            );
    });

    it('will require the missing fields if fee type is flat fee', function () {
        patchJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.update',
                parameters: ['referralHubAgreement' => $this->agreement->id]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::PersonalLoan,
                        'feeType' => ReferralHubFeeType::FlatFee,
                        'fees' => [[]],
                    ],
                ],
            ],
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'rates.0.fees.0.feePaid',
                'rates.0.fees.0.minimumNaf'
            );
    });

    it('will terminate existing active agreement without notifying the executors', function () {
        Mail::fake();

        patchJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.update',
                parameters: ['referralHubAgreement' => $this->agreement->id]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::ConsumerAsset,
                        'feeType' => ReferralHubFeeType::FlatFee,
                        'fees' => [
                            [
                                'minimumNaf' => '900',
                                'maximumNaf' => '4000',
                                'feePaid' => '200',
                            ],
                        ],
                    ],
                ],
            ],
            headers: $this->authenticateAs($this->hubAppManager),
        )->assertOk();

        expect($this->agreement->fresh())
            ->terminated_at->not->toBeNull()
            ->terminated_by_id->not->toBeNull();

        Mail::assertNotQueued(TerminateOwnedReferralHubAgreementMailable::class);
    });

    it('will send an updated referral hub agreement email to the principals', function () {
        Mail::fake();

        patchJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.update',
                parameters: ['referralHubAgreement' => $this->agreement->id]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::ConsumerAsset,
                        'feeType' => ReferralHubFeeType::FlatFee,
                        'fees' => [
                            [
                                'minimumNaf' => '900',
                                'maximumNaf' => '4000',
                                'feePaid' => '200',
                            ],
                        ],
                    ],
                ],
            ],
            headers: $this->authenticateAs($this->hubAppManager),
        )->assertOk();

        expect($queuedEmails = Mail::queued(SendUpdatedReferralHubAgreementMailable::class))
            ->toHaveCount(1)
            ->and($mailable = $queuedEmails[0])
            ->requestedBy->id->toBe($this->agreementUser->id)
            ->referralHub->id->toBe($this->referralHub->id)
            ->hasSubject('Referral Agreement for Sign Off | Asset Finance Exchange')
            ->and($mailable)->assertSeeInHtml('Referral Agreement Updated')
            ->and($mailable)->hasTo($this->agreementUser->email, $this->agreementUser->name);
    });

    it('throws an error if user has no access to manage the referral hub', function () {
        withoutExceptionHandling();

        patchJson(
            uri: route(
                name: 'api.v2.referral-hubs.owned.agreements.update',
                parameters: ['referralHubAgreement' => $this->agreement->id]),
            data: [
                'rates' => [
                    [
                        'loanType' => ReferralHubLoanType::ConsumerAsset,
                        'feeType' => ReferralHubFeeType::FlatFee,
                        'fees' => [
                            [
                                'minimumNaf' => '900',
                                'maximumNaf' => '4000',
                                'feePaid' => '200',
                            ],
                        ],
                    ],
                ],
            ],
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        );
    })->throws(RuntimeException::class);
});
