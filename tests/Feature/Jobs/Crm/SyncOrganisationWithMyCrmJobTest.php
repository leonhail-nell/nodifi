<?php

declare(strict_types=1);

use App\Actions\MyCrm\SyncOrganisationWithMyCrm;
use App\Jobs\Crm\SyncOrganisationWithMyCrmJob;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Contacts\CreateEntityContactRequest;
use App\MyCRM\Requests\Contacts\UpdateEntityContactRequest;
use App\User;
use Illuminate\Support\Facades\Exceptions;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(SyncOrganisationWithMyCrmJob::class, function () {
    it('creates entity in MyCRM when organisation has no mycrm_id and owner has mycrm_id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => '98765']);
        $group = Group::factory()->create();

        $organisation = Organisation::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'mycrm_id' => null,
                'legal_name' => 'Test Company Pty Ltd',
            ]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            CreateEntityContactRequest::class => MockResponse::make([
                'entityId' => 12345678,
                'type' => ContactType::Entity->value,
            ], status: 201),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        (new SyncOrganisationWithMyCrmJob($organisation))->handle(app(SyncOrganisationWithMyCrm::class));

        $mockedClient->getMockClient()->assertSent(CreateEntityContactRequest::class);

        expect($organisation->fresh())
            ->mycrm_id->toBe(12345678);
    });

    it('updates entity in MyCRM when organisation already has mycrm_id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => '98765']);
        $group = Group::factory()->create();

        $organisation = Organisation::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($group)
            ->company()
            ->create([
                'mycrm_id' => 12345678,
                'legal_name' => 'Test Company Pty Ltd',
            ]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            UpdateEntityContactRequest::class => MockResponse::make(status: 204),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        (new SyncOrganisationWithMyCrmJob($organisation))->handle(app(SyncOrganisationWithMyCrm::class));

        $mockedClient->getMockClient()->assertSent(UpdateEntityContactRequest::class);
    });

    it('does nothing when owner lacks mycrm_id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => null]);
        $group = Group::factory()->create();

        $organisation = Organisation::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($group)
            ->company()
            ->create(['mycrm_id' => null]);

        app()->instance(MyCrm::class, $mockedClient = test()->mycrmClient([]));

        (new SyncOrganisationWithMyCrmJob($organisation))->handle(app(SyncOrganisationWithMyCrm::class));

        $mockedClient->getMockClient()->assertNothingSent();
    });

    it('handles MyCRM create failure gracefully without throwing', function () {
        config(['services.mycrm.sync_enabled' => true]);

        Exceptions::fake();

        $owner = User::factory()->create(['mycrm_id' => '98765']);
        $group = Group::factory()->create();

        $organisation = Organisation::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($group)
            ->company()
            ->create(['mycrm_id' => null]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            CreateEntityContactRequest::class => MockResponse::make([
                'error' => 'Internal Server Error',
            ], status: 500),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        (new SyncOrganisationWithMyCrmJob($organisation))->handle(app(SyncOrganisationWithMyCrm::class));

        Exceptions::assertReportedCount(1);

        expect($organisation->fresh()->mycrm_id)->toBeNull();
    });

    it('handles MyCRM update failure gracefully without throwing', function () {
        config(['services.mycrm.sync_enabled' => true]);

        Exceptions::fake();

        $owner = User::factory()->create(['mycrm_id' => '98765']);
        $group = Group::factory()->create();

        $organisation = Organisation::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($group)
            ->company()
            ->create(['mycrm_id' => 12345678]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            UpdateEntityContactRequest::class => MockResponse::make([
                'error' => 'Internal Server Error',
            ], status: 500),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        (new SyncOrganisationWithMyCrmJob($organisation))->handle(app(SyncOrganisationWithMyCrm::class));

        Exceptions::assertReportedCount(1);

        // mycrm_id should remain unchanged after a failed update
        expect($organisation->fresh()->mycrm_id)->toBe(12345678);
    });
});
