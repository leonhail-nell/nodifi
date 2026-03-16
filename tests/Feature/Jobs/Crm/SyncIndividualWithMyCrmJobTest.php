<?php

declare(strict_types=1);

use App\Actions\MyCrm\SyncIndividualWithMyCrm;
use App\Jobs\Crm\SyncIndividualWithMyCrmJob;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Contacts\CreatePersonContactRequest;
use App\MyCRM\Requests\Contacts\UpdatePersonContactRequest;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Exceptions;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(SyncIndividualWithMyCrmJob::class, function () {
    it('creates person in MyCRM when individual has no mycrm_id and owner has mycrm_id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => '12345']);
        $brokerGroup = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'mycrm_id' => null,
                'first_name' => 'John',
                'last_name' => 'Smith',
                'email' => 'john@example.test',
                'phone' => AustralianPhoneNumber::make('0445786315'),
            ]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            CreatePersonContactRequest::class => MockResponse::make([
                'personId' => 999,
                'firstName' => 'John',
                'lastName' => 'Smith',
            ], status: 201),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        (new SyncIndividualWithMyCrmJob($individual))->handle(app(SyncIndividualWithMyCrm::class));

        $mockedClient->getMockClient()->assertSent(CreatePersonContactRequest::class);

        expect($individual->fresh())
            ->mycrm_id->toBe(999);
    });

    it('updates person in MyCRM when individual already has mycrm_id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => '12345']);
        $brokerGroup = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'mycrm_id' => 999,
                'first_name' => 'John',
                'last_name' => 'Smith',
                'email' => 'john@example.test',
                'phone' => AustralianPhoneNumber::make('0445786315'),
            ]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            UpdatePersonContactRequest::class => MockResponse::make([
                'personId' => 999,
                'firstName' => 'John',
                'lastName' => 'Smith',
            ], status: 200),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        (new SyncIndividualWithMyCrmJob($individual))->handle(app(SyncIndividualWithMyCrm::class));

        $mockedClient->getMockClient()->assertSent(UpdatePersonContactRequest::class);
    });

    it('does nothing when owner lacks mycrm_id', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => null]);
        $brokerGroup = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($brokerGroup)
            ->create(['mycrm_id' => null]);

        app()->instance(MyCrm::class, $mockedClient = test()->mycrmClient([]));

        (new SyncIndividualWithMyCrmJob($individual))->handle(app(SyncIndividualWithMyCrm::class));

        $mockedClient->getMockClient()->assertNothingSent();
    });

    it('uses marketing consent from individual model when creating person', function () {
        config(['services.mycrm.sync_enabled' => true]);

        $owner = User::factory()->create(['mycrm_id' => '12345']);
        $brokerGroup = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'mycrm_id' => null,
                'marketing_consent' => true,
                'first_name' => 'Jane',
                'last_name' => 'Doe',
            ]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            CreatePersonContactRequest::class => MockResponse::make([
                'personId' => 888,
                'firstName' => 'Jane',
                'lastName' => 'Doe',
            ], status: 201),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        (new SyncIndividualWithMyCrmJob($individual))->handle(app(SyncIndividualWithMyCrm::class));

        $mockedClient->getMockClient()->assertSent(CreatePersonContactRequest::class);

        expect($individual->fresh()->mycrm_id)->toBe(888);
    });

    it('handles MyCRM create failure gracefully without throwing', function () {
        config(['services.mycrm.sync_enabled' => true]);

        Exceptions::fake();

        $owner = User::factory()->create(['mycrm_id' => '12345']);
        $brokerGroup = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($brokerGroup)
            ->create(['mycrm_id' => null]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            CreatePersonContactRequest::class => MockResponse::make([
                'error' => 'Internal Server Error',
            ], status: 500),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        (new SyncIndividualWithMyCrmJob($individual))->handle(app(SyncIndividualWithMyCrm::class));

        Exceptions::assertReportedCount(1);

        expect($individual->fresh()->mycrm_id)->toBeNull();
    });

    it('handles MyCRM update failure gracefully without throwing', function () {
        config(['services.mycrm.sync_enabled' => true]);

        Exceptions::fake();

        $owner = User::factory()->create(['mycrm_id' => '12345']);
        $brokerGroup = Group::factory()->newcrm()->create();

        $individual = Individual::factory()
            ->ownedBy($owner)
            ->ownedByBrokerGroup($brokerGroup)
            ->create([
                'mycrm_id' => 999,
                'phone' => AustralianPhoneNumber::make('0445786315'),
            ]);

        $mockedClient = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            UpdatePersonContactRequest::class => MockResponse::make([
                'error' => 'Internal Server Error',
            ], status: 500),
        ]);

        app()->instance(MyCrm::class, $mockedClient);

        (new SyncIndividualWithMyCrmJob($individual))->handle(app(SyncIndividualWithMyCrm::class));

        Exceptions::assertReportedCount(1);

        // mycrm_id should remain unchanged after a failed update
        expect($individual->fresh()->mycrm_id)->toBe(999);
    });
});
