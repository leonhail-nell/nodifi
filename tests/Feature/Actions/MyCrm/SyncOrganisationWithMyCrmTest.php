<?php

declare(strict_types=1);

use App\Actions\MyCrm\SyncOrganisationWithMyCrm;
use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Data\Contacts\Entities\UpdateEntityData;
use App\MyCRM\Enums\EntityType;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Contacts\CreateEntityContactRequest;
use App\MyCRM\Requests\Contacts\UpdateEntityContactRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('MyCRM');

describe(SyncOrganisationWithMyCrm::class, function () {
    describe('when sync is disabled', function () {
        beforeEach(function () {
            config(['services.mycrm.sync_enabled' => false]);
        });

        it('skips entity creation and returns null', function () {
            $mockedClient = test()->mycrmClient([]);
            app()->instance(MyCrm::class, $mockedClient);

            $result = app(SyncOrganisationWithMyCrm::class)->createEntity(
                adviserId: 123,
                data: new CreateEntityData(
                    type: EntityType::Company,
                    businessNumber: '12345678901',
                    companyNumber: '123456789',
                    name: 'Test Company Pty Ltd',
                    companyName: 'Test Company',
                    industryCode: null,
                    email: 'company@example.test',
                    phoneNumber: '0412345678',
                    notes: null,
                    allocatedAdviserId: 123,
                    addresses: [],
                ),
            );

            expect($result)->toBeNull();

            $mockedClient->getMockClient()->assertNothingSent();
        });

        it('skips entity update without sending any request', function () {
            $mockedClient = test()->mycrmClient([]);
            app()->instance(MyCrm::class, $mockedClient);

            app(SyncOrganisationWithMyCrm::class)->updateEntity(
                mycrmId: 456,
                adviserId: 123,
                data: new UpdateEntityData(
                    businessNumber: '12345678901',
                    companyNumber: '123456789',
                    name: 'Test Company Pty Ltd',
                    companyName: 'Test Company',
                    industryCode: null,
                    email: 'company@example.test',
                    phoneNumber: '0412345678',
                    notes: null,
                ),
            );

            $mockedClient->getMockClient()->assertNothingSent();
        });
    });

    describe('when sync is enabled', function () {
        beforeEach(function () {
            config(['services.mycrm.sync_enabled' => true]);
        });

        it('creates an entity in MyCRM and returns the entity ID', function () {
            $mockedClient = test()->mycrmClient([
                GetClientCredentialsTokenRequest::class => MockResponse::make([
                    'access_token' => 'test_access_token',
                ], status: 200),
                CreateEntityContactRequest::class => MockResponse::make([
                    'entityId' => 999,
                    'name' => 'Test Company Pty Ltd',
                ], status: 201),
            ]);

            app()->instance(MyCrm::class, $mockedClient);

            $result = app(SyncOrganisationWithMyCrm::class)->createEntity(
                adviserId: 123,
                data: new CreateEntityData(
                    type: EntityType::Company,
                    businessNumber: '12345678901',
                    companyNumber: '123456789',
                    name: 'Test Company Pty Ltd',
                    companyName: 'Test Company',
                    industryCode: null,
                    email: 'company@example.test',
                    phoneNumber: '0412345678',
                    notes: null,
                    allocatedAdviserId: 123,
                    addresses: [],
                ),
            );

            expect($result)->toBe(999);

            $mockedClient->getMockClient()->assertSent(CreateEntityContactRequest::class);
        });

        it('updates an entity in MyCRM', function () {
            $mockedClient = test()->mycrmClient([
                GetClientCredentialsTokenRequest::class => MockResponse::make([
                    'access_token' => 'test_access_token',
                ], status: 200),
                UpdateEntityContactRequest::class => MockResponse::make([], status: 200),
            ]);

            app()->instance(MyCrm::class, $mockedClient);

            app(SyncOrganisationWithMyCrm::class)->updateEntity(
                mycrmId: 456,
                adviserId: 123,
                data: new UpdateEntityData(
                    businessNumber: '12345678901',
                    companyNumber: '123456789',
                    name: 'Test Company Pty Ltd',
                    companyName: 'Test Company',
                    industryCode: null,
                    email: 'company@example.test',
                    phoneNumber: '0412345678',
                    notes: null,
                ),
            );

            $mockedClient->getMockClient()->assertSent(UpdateEntityContactRequest::class);
        });
    });
});
