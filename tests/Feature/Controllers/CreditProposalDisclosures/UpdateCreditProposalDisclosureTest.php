<?php

declare(strict_types=1);
use App\Enums\CreditProposalDisclosureStatus;
use App\Models\Application as Models;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksForrest;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)->group('Slow', 'DocumentGeneration', 'DocumentGeneration-CreditProposalDisclosure');

it('can generate a credit proposal disclosure for a person', function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
    ]);

    Queue::fake();

    $application = Models\Application::factory()
        ->consumerIndividual()
        ->owned()
        ->has(Models\Loan::factory()->pepper())
        ->has(Models\CreditProposalDisclosure::factory([
            'tmd_client_fit' => null,
            'tmd_client_recommendation_reason' => null,
            'tmd_client_recommendation_reason_other' => null,
            'referral_payment' => null,
            'referral_partner_name' => null,
            'referral_fee_estimate' => null,
            'lender_name' => null,
        ])->current())
        ->create();

    $application->owner->update([
        'username' => 'LMAF.070572',
        'mycrm_id' => '123456',
    ]);

    $application->owner->userSetting->update([
        'can_use_document_data_via_mycrm' => true,
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->postJson(route('applications.credit-proposal-disclosures.generate', [
            $application,
        ]))
        ->assertOk();

    $this->assertDatabaseHas(Models\CreditProposalDisclosure::class, [
        'application_id' => $application->id,
        'status' => CreditProposalDisclosureStatus::Current->name,
    ]);

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

it('ensures user has access to generate disclosure', function (string $user, int $expected) {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
    ]);

    Queue::fake();

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->consumerIndividual()
        ->owned()
        ->has(Models\CreditProposalDisclosure::factory()->current())
        ->has(Models\Loan::factory()->pepper())
        ->create();
    $application->owner->update([
        'username' => 'LMAF.070572',
        'mycrm_id' => '123456',
    ]);

    $application->owner->userSetting->update([
        'can_use_document_data_via_mycrm' => true,
    ]);

    Passport::actingAs($this->resolveActor($user));

    $this
        ->postJson(route('applications.credit-proposal-disclosures.generate', [
            $application,
        ]))
        ->assertStatus($expected);
})->with([
    'Admin' => ['admin', Response::HTTP_OK],
    'Tenant App Manager' => ['tenant_app_manager', Response::HTTP_OK],
    'Group App Manager' => ['group_app_manager', Response::HTTP_FORBIDDEN],
    'User' => ['user', Response::HTTP_FORBIDDEN],
]);

it('allows group app manager with access', function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
    ]);

    Queue::fake();

    Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->consumerIndividual()
        ->owned()
        ->has(Models\CreditProposalDisclosure::factory()->current())
        ->has(Models\Loan::factory()->pepper())
        ->create([
            'group_id' => $actor->groups->first()->id,
        ]);
    $application->owner->update([
        'username' => 'LMAF.070572',
        'mycrm_id' => '123456',
    ]);

    $application->owner->userSetting->update([
        'can_use_document_data_via_mycrm' => true,
    ]);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.generate', [
            $application,
        ]))
        ->assertOk();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

it('disallows regular group user', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->owned()
        ->has(Models\CreditProposalDisclosure::factory()->current())
        ->has(Models\Loan::factory()->pepper())
        ->create([
            'group_id' => $actor->groups->first()->id,
        ]);
    $application->owner->update([
        'username' => 'LMAF.070572',
        'mycrm_id' => '123456',
    ]);

    $application->owner->userSetting->update([
        'can_use_document_data_via_mycrm' => false,
    ]);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.generate', [
            $application,
        ]))
        ->assertForbidden();
});

it('allows application owner to update credit proposal disclosure', function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
    ]);

    Queue::fake();

    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->consumerIndividual()
        ->owned()
        ->has(Models\CreditProposalDisclosure::factory()->current())
        ->has(Models\Loan::factory()->pepper())
        ->create([
            'owner_user_id' => $actor->id,
        ]);
    $application->owner->update([
        'username' => 'LMAF.070572',
        'mycrm_id' => '123456',
    ]);

    $application->owner->userSetting->update([
        'can_use_document_data_via_mycrm' => true,
    ]);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.generate', [
            $application,
        ]))
        ->assertOk();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

it('allows application user to update credit proposal disclosure', function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
    ]);

    Queue::fake();

    Passport::actingAs($actor = $this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->consumerIndividual()
        ->has(Models\CreditProposalDisclosure::factory()->current())
        ->has(Models\Loan::factory()->pepper())
        ->owned()
        ->create();
    $application->users()->attach($actor);
    $application->owner->update([
        'username' => 'LMAF.070572',
        'mycrm_id' => '123456',
    ]);

    $application->owner->userSetting->update([
        'can_use_document_data_via_mycrm' => true,
    ]);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.generate', [
            $application,
        ]))
        ->assertOk();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});

test('a user cannot update credit proposal disclosure for another application', function () {
    Passport::actingAs($this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->has(Models\CreditProposalDisclosure::factory())
        ->has(Models\Loan::factory()->pepper())
        ->owned()
        ->create();

    $application->owner->userSetting->update([
        'can_use_document_data_via_mycrm' => false,
    ]);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.generate', [
            $application,
        ]))
        ->assertForbidden();
});

it('does not duplicate a current credit disclosure', function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
    ]);

    Queue::fake();

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()
        ->consumerIndividual()
        ->has(Models\CreditProposalDisclosure::factory([
            'tmd_client_fit' => null,
            'tmd_client_recommendation_reason' => null,
            'tmd_client_recommendation_reason_other' => null,
            'referral_payment' => null,
            'referral_partner_name' => null,
            'referral_fee_estimate' => null,
        ])->current())
        ->has(Models\Loan::factory()->pepper())
        ->owned()
        ->create();
    $application->owner->update([
        'username' => 'LMAF.070572',
        'mycrm_id' => '123456',
    ]);

    $application->owner->userSetting->update([
        'can_use_document_data_via_mycrm' => true,
    ]);

    Passport::actingAs($application->owner);

    $this
        ->postJson(route('applications.credit-proposal-disclosures.generate', [
            $application,
        ]))
        ->assertOk();

    $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
});
