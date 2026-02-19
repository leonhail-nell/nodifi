<?php

declare(strict_types=1);

use App\Actions\MyCrm\SyncIndividualWithMyCrm;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\MyCRM\Data\Contacts\People\UpdatePersonData;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Contacts\CreatePersonContactRequest;
use App\MyCRM\Requests\Contacts\UpdatePersonContactRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('MyCRM');

describe(SyncIndividualWithMyCrm::class, function () {
    describe('when sync is disabled', function () {
        beforeEach(function () {
            config(['services.mycrm.sync_enabled' => false]);
        });

        it('skips person creation and returns null', function () {
            $mockedClient = test()->mycrmClient([]);
            app()->instance(MyCrm::class, $mockedClient);

            $result = app(SyncIndividualWithMyCrm::class)->createPerson(
                adviserId: 123,
                data: new CreatePersonData(
                    email: 'john@example.test',
                    allocatedAdviserId: 123,
                    gender: null,
                    mobilePhone: '0412345678',
                    firstName: 'John',
                    middleName: '',
                    lastName: 'Smith',
                    dateOfBirth: null,
                    addresses: [],
                    consentMarketing: false,
                ),
            );

            expect($result)->toBeNull();

            $mockedClient->getMockClient()->assertNothingSent();
        });

        it('skips person update without sending any request', function () {
            $mockedClient = test()->mycrmClient([]);
            app()->instance(MyCrm::class, $mockedClient);

            app(SyncIndividualWithMyCrm::class)->updatePerson(
                mycrmId: 456,
                adviserId: 123,
                data: new UpdatePersonData(
                    email: 'john@example.test',
                    mobilePhone: '0412345678',
                    firstName: 'John',
                    middleName: '',
                    lastName: 'Smith',
                    dateOfBirth: null,
                    consentMarketing: false,
                ),
            );

            $mockedClient->getMockClient()->assertNothingSent();
        });

        it('skips segmentation membership update without sending any request', function () {
            $mockedClient = test()->mycrmClient([]);
            app()->instance(MyCrm::class, $mockedClient);

            app(SyncIndividualWithMyCrm::class)->updateSegmentationMemberships(
                mycrmId: 456,
                adviserId: 123,
                segmentationIds: ['tag-a', 'tag-b'],
            );

            $mockedClient->getMockClient()->assertNothingSent();
        });
    });

    describe('when sync is enabled', function () {
        beforeEach(function () {
            config(['services.mycrm.sync_enabled' => true]);
        });

        it('creates a person in MyCRM and returns the person ID', function () {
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

            $result = app(SyncIndividualWithMyCrm::class)->createPerson(
                adviserId: 123,
                data: new CreatePersonData(
                    email: 'john@example.test',
                    allocatedAdviserId: 123,
                    gender: null,
                    mobilePhone: '0412345678',
                    firstName: 'John',
                    middleName: '',
                    lastName: 'Smith',
                    dateOfBirth: null,
                    addresses: [],
                    consentMarketing: false,
                ),
            );

            expect($result)->toBe(999);

            $mockedClient->getMockClient()->assertSent(CreatePersonContactRequest::class);
        });

        it('updates a person in MyCRM', function () {
            $mockedClient = test()->mycrmClient([
                GetClientCredentialsTokenRequest::class => MockResponse::make([
                    'access_token' => 'test_access_token',
                ], status: 200),
                UpdatePersonContactRequest::class => MockResponse::make([], status: 200),
            ]);

            app()->instance(MyCrm::class, $mockedClient);

            app(SyncIndividualWithMyCrm::class)->updatePerson(
                mycrmId: 456,
                adviserId: 123,
                data: new UpdatePersonData(
                    email: 'john@example.test',
                    mobilePhone: '0412345678',
                    firstName: 'John',
                    middleName: '',
                    lastName: 'Smith',
                    dateOfBirth: null,
                    consentMarketing: false,
                ),
            );

            $mockedClient->getMockClient()->assertSent(UpdatePersonContactRequest::class);
        });
    });
});
