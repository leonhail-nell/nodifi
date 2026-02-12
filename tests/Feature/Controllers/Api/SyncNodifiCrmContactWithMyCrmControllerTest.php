<?php

declare(strict_types=1);

use App\Enums\RequestHeader;
use App\Events\NodifiCrm\ContactCreated;
use App\Events\NodifiCrm\ContactUpdated;
use App\Http\Controllers\Api\Application\SyncNodifiCrmContactWithMyCrmController;
use App\Http\Responses\BadRequestResponse;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Enums\EntityType;
use App\MyCRM\Requests\Contacts\CreateEntityContactRequest;
use App\MyCRM\Requests\Contacts\CreatePersonContactRequest;
use App\MyCRM\Requests\Contacts\UpdateEntityContactRequest;
use App\MyCRM\Requests\Contacts\UpdatePersonContactRequest;
use App\MyCRM\Requests\Contacts\UpdatePersonSegmentationRequest;
use App\Salesforce\Enums\SalesforceObject;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\GetRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group(
    'MyCRM',
    'Salesforce',
    'SalesforceContactSync'
);

describe(SyncNodifiCrmContactWithMyCrmController::class, function () {
    it('authorises the contact sync endpoint', function () {
        postJson(route('api.v2.salesforce.contacts.store'), [])->assertUnauthorized();
    });

    it('requires the specified user id is active when creating people', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                        ],
                    ],
                ],
            ]),
        ]);

        Passport::actingAs(test()->resolveActor('user'));
        User::factory()->inactive()->create([
            'id' => 1033915807815364608,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAc',
            'type' => 'Contact',
        ])->assertBadRequest('userId')->assertJson(fn (AssertableJson $json) => $json
            ->where('error', BadRequestResponse::inactiveOrMissingMyCrmReference()->getMessage())
        );

        Saloon::assertNotSent(GetClientCredentialsTokenRequest::class);
        Saloon::assertNotSent(CreatePersonContactRequest::class);
        Saloon::assertNotSent(UpdatePersonSegmentationRequest::class);
    });

    it('requires the specified user id has a mycrm account when creating people', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                        ],
                    ],
                ],
            ]),
        ]);

        Passport::actingAs(test()->resolveActor('user'));
        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => null,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAc',
            'type' => 'Contact',
        ])->assertBadRequest('userId')->assertJson(fn (AssertableJson $json) => $json
            ->where('error', BadRequestResponse::inactiveOrMissingMyCrmReference()->getMessage())
        );

        Saloon::assertNotSent(GetClientCredentialsTokenRequest::class);
        Saloon::assertNotSent(CreatePersonContactRequest::class);
        Saloon::assertNotSent(UpdatePersonSegmentationRequest::class);
    });

    it('requires the specified user id is active when creating entities', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            GetRecord::class => MockResponse::make([
                'Id' => '0019200000jDcahAAC',
                'Owner' => [
                    'NodifiUserId__c' => 1033915807815364608,
                ],
            ]),
        ]);

        Passport::actingAs(test()->resolveActor('user'));
        User::factory()->inactive()->create([
            'id' => 1033915807815364608,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0019200000jDcahAAC',
            'type' => 'Account',
        ])->assertBadRequest('userId')->assertJson(fn (AssertableJson $json) => $json
            ->where('error', BadRequestResponse::inactiveOrMissingMyCrmReference()->getMessage())
        );

        Saloon::assertNotSent(GetClientCredentialsTokenRequest::class);
        Saloon::assertNotSent(CreateEntityContactRequest::class);
    });

    it('requires the specified user id has a mycrm account when creating entities', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            GetRecord::class => MockResponse::make([
                'Id' => '0019200000jDcahAAC',
                'Owner' => [
                    'NodifiUserId__c' => 1033915807815364608,
                ],
            ]),
        ]);

        Passport::actingAs(test()->resolveActor('user'));
        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => null,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAc',
            'type' => 'Account',
        ])->assertBadRequest('userId')->assertJson(fn (AssertableJson $json) => $json
            ->where('error', BadRequestResponse::inactiveOrMissingMyCrmReference()->getMessage())
        );

        Saloon::assertNotSent(GetClientCredentialsTokenRequest::class);
        Saloon::assertNotSent(CreateEntityContactRequest::class);
    });

    it('requires the specified user id is active when updating entities', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            GetRecord::class => MockResponse::make([
                'Id' => '0019200000jDcahAAC',
                'MyCRMID__c' => '102938475',
                'Owner' => [
                    'NodifiUserId__c' => 1033915807815364608,
                ],
            ]),
        ]);

        Passport::actingAs(test()->resolveActor('user'));
        User::factory()->inactive()->create([
            'id' => 1033915807815364608,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAc',
            'type' => 'Account',
        ])->assertBadRequest('userId')->assertJson(fn (AssertableJson $json) => $json
            ->where('error', BadRequestResponse::inactiveOrMissingMyCrmReference()->getMessage())
        );

        Saloon::assertNotSent(GetClientCredentialsTokenRequest::class);
        Saloon::assertNotSent(UpdateEntityContactRequest::class);
    });

    it('requires the specified user id has a mycrm account when updating entities', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            GetRecord::class => MockResponse::make([
                'Id' => '0019200000jDcahAAC',
                'MyCRMID__c' => '102938475',
                'Owner' => [
                    'NodifiUserId__c' => 1033915807815364608,
                ],
            ]),
        ]);

        Passport::actingAs(test()->resolveActor('user'));
        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => null,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAc',
            'type' => 'Account',
        ])->assertBadRequest('userId')->assertJson(fn (AssertableJson $json) => $json
            ->where('error', BadRequestResponse::inactiveOrMissingMyCrmReference()->getMessage())
        );

        Saloon::assertNotSent(GetClientCredentialsTokenRequest::class);
        Saloon::assertNotSent(CreateEntityContactRequest::class);
    });

    it('can create a new person contact in mycrm from a nodificrm contact', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000lVvn4AAC',
                        'MyCRMID__c' => null,
                        'Email' => 'new.broker@nodifi.test',
                        'Phone' => '',
                        'MobilePhone' => '0498765432',
                        'FirstName' => 'New',
                        'MiddleName' => 'Test',
                        'LastName' => 'Broker',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => [
                            'totalSize' => 1,
                            'records' => [
                                [
                                    'Campaign' => [
                                        'Name' => 'Asset Finance: Business Newsletter',
                                    ],
                                ],
                            ],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
                'expires_in' => 3600,
            ]),
            CreatePersonContactRequest::class => MockResponse::make([
                'personId' => 29384756,
                'type' => ContactType::Person->value,
            ]),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
        ])->assertCreated()->assertJson(function (AssertableJson $json) {
            $json->where('id', 29384756)->where('type', ContactType::Person->value);
        });

        Saloon::mockClient()->assertSentInOrder([
            LoginApiUser::class,
            ExecuteQuery::class,
            GetClientCredentialsTokenRequest::class,
            GetClientCredentialsTokenRequest::class, // This is called twice, but cached token used second time
            function (CreatePersonContactRequest $request) {
                expect($request)->toHaveHeader(RequestHeader::MyCrmOnBehalfOfUser, 12093487);

                AssertableJson::fromArray($request->body()->all())
                    ->where('email', 'new.broker@nodifi.test')
                    ->where('allocatedAdviserId', 12093487)
                    ->where('gender', null)
                    ->where('mobilePhone', '0498765432')
                    ->where('firstName', 'New')
                    ->where('middleName', 'Test')
                    ->where('lastName', 'Broker')
                    ->where('dateOfBirth', '1990-01-02')
                    ->where('title', 'Principal')
                    ->where('addresses', [])
                    ->has('consentOptions', fn (AssertableJson $json) => $json
                        ->where('consentMarketing', true)
                        ->etc()
                    );

                return true;
            },
            function (UpdatePersonSegmentationRequest $request) {
                AssertableJson::fromArray($request->body()->all())
                    ->has('categories', 1)
                    ->where('categories', ['Asset Finance: Business Newsletter']);

                return true;
            },
        ]);
    });

    it('requires the specified user id is active when updating contacts', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'MyCRMID__c' => '102938475',
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
                'expires_in' => 3600,
            ]),
            UpdatePersonContactRequest::class => MockResponse::make([
                'personId' => 29384756,
                'type' => ContactType::Person->value,
            ]),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));
        User::factory()->inactive()->create([
            'id' => 1033915807815364608,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAc',
            'type' => 'Contact',
        ])->assertBadRequest('userId')->assertJson(fn (AssertableJson $json) => $json
            ->where('error', BadRequestResponse::inactiveOrMissingMyCrmReference()->getMessage())
        );

        Saloon::assertNotSent(GetClientCredentialsTokenRequest::class);
        Saloon::assertNotSent(UpdatePersonContactRequest::class);
        Saloon::assertNotSent(UpdatePersonSegmentationRequest::class);
    });

    it('requires the specified user id has a mycrm account when updating contacts', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'MyCRM_ID__c' => '102938475',
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
                'expires_in' => 3600,
            ]),
            UpdatePersonContactRequest::class => MockResponse::make([
                'personId' => 29384756,
                'type' => ContactType::Person->value,
            ]),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));
        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => null,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAc',
            'type' => 'Contact',
        ])->assertBadRequest('userId')->assertJson(fn (AssertableJson $json) => $json
            ->where('error', BadRequestResponse::inactiveOrMissingMyCrmReference()->getMessage())
        );

        Saloon::assertNotSent(GetClientCredentialsTokenRequest::class);
        Saloon::assertNotSent(CreatePersonContactRequest::class);
        Saloon::assertNotSent(UpdatePersonSegmentationRequest::class);
    });

    it('syncs segmentation data when creating a contact if there are no campaign members', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000lVvn4AAC',
                        'MyCRMID__c' => null,
                        'Email' => 'new.broker@nodifi.test',
                        'Phone' => '',
                        'MobilePhone' => '0498765432',
                        'FirstName' => 'New',
                        'MiddleName' => 'Test',
                        'LastName' => 'Broker',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => [
                            'totalSize' => 0,
                            'records' => [],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            CreatePersonContactRequest::class => MockResponse::make([
                'personId' => 10293847,
                'type' => ContactType::Person->value,
            ]),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
        ])->assertCreated()->assertJson(function (AssertableJson $json) {
            $json->where('id', 10293847)->where('type', ContactType::Person->value);
        });

        Saloon::mockClient()->assertSentInOrder([
            LoginApiUser::class,
            ExecuteQuery::class,
            GetClientCredentialsTokenRequest::class,
            GetClientCredentialsTokenRequest::class,
            CreatePersonContactRequest::class,
            function (UpdatePersonSegmentationRequest $request) {
                AssertableJson::fromArray($request->body()->all())
                    ->has('categories', 0);

                return true;
            },
        ]);
    });

    it('can update an existing person contact in mycrm from a nodificrm contact', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000lVvn4AAC',
                        'MyCRMID__c' => '102938475',
                        'Email' => 'existing.broker@nodifi.test',
                        'Phone' => '',
                        'MobilePhone' => '0498765432',
                        'FirstName' => 'Existing',
                        'MiddleName' => 'Test',
                        'LastName' => 'Broker',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => true,
                        'CampaignMembers' => [
                            'totalSize' => 1,
                            'records' => [
                                [
                                    'Campaign' => [
                                        'Name' => 'Asset Finance: Business Newsletter',
                                    ],
                                ],
                            ],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            UpdatePersonContactRequest::class => MockResponse::make(status: 204),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
        ])->assertNoContent();

        Saloon::mockClient()->assertSentInOrder([
            LoginApiUser::class,
            ExecuteQuery::class,
            GetClientCredentialsTokenRequest::class,
            GetClientCredentialsTokenRequest::class,
            function (UpdatePersonContactRequest $request) {
                expect($request)->toHaveHeader(RequestHeader::MyCrmOnBehalfOfUser, 12093487);

                AssertableJson::fromArray($request->body()->all())
                    ->where('email', 'existing.broker@nodifi.test')
                    ->where('gender', null)
                    ->where('mobilePhone', '0498765432')
                    ->where('firstName', 'Existing')
                    ->where('middleName', 'Test')
                    ->where('lastName', 'Broker')
                    ->where('dateOfBirth', '1990-01-02')
                    ->where('title', 'Principal')
                    ->has('consentOptions', fn (AssertableJson $json) => $json
                        ->where('consentMarketing', false)
                        ->where('electronicMessaging', false)
                        ->where('privacyActSigned', false)
                        ->where('thirdPartyDisclosure', false)
                    );

                return true;
            },
            function (UpdatePersonSegmentationRequest $request) {
                expect($request)->toHaveHeader(RequestHeader::MyCrmOnBehalfOfUser, 12093487);

                AssertableJson::fromArray($request->body()->all())
                    ->has('categories', 1)
                    ->where('categories', ['Asset Finance: Business Newsletter']);

                return true;
            },
        ]);
    });

    it('syncs segmentation data when updating a contact if there are no campaign members', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000lVvn4AAC',
                        'MyCRMID__c' => '102938475',
                        'Email' => 'existing.broker@nodifi.test',
                        'Phone' => '',
                        'MobilePhone' => '0498765432',
                        'FirstName' => 'Existing',
                        'MiddleName' => 'Test',
                        'LastName' => 'Broker',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => true,
                        'CampaignMembers' => [
                            'totalSize' => 0,
                            'records' => [],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            UpdatePersonContactRequest::class => MockResponse::make(status: 204),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
        ])->assertNoContent();

        Saloon::mockClient()->assertSentInOrder([
            LoginApiUser::class,
            ExecuteQuery::class,
            GetClientCredentialsTokenRequest::class,
            GetClientCredentialsTokenRequest::class,
            UpdatePersonContactRequest::class,
            function (UpdatePersonSegmentationRequest $request) {
                AssertableJson::fromArray($request->body()->all())
                    ->has('categories', 0);

                return true;
            },
        ]);
    });

    it('can create a new account contact in mycrm from a nodificrm contact', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            GetRecord::class => MockResponse::make([
                'Id' => '0019200000jDcahAAC',
                'EntityType__c' => 'Company',
                'MyCRM_ID__c' => null,
                'Email__c' => 'widget.testing@nodifi.test',
                'Phone' => '0498765432',
                'AccountName__c' => 'Widget Testing Pty Limited',
                'BusinessName__c' => 'Testing Widgets',
                'Owner' => [
                    'NodifiUserId__c' => 1033915807815364608,
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            CreateEntityContactRequest::class => MockResponse::make([
                'entityId' => 2837465,
                'type' => ContactType::Entity->value,
            ]),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0019200000jDcahAAC',
            'type' => SalesforceObject::Account->value,
        ])->assertCreated()->assertJson(function (AssertableJson $json) {
            $json->where('id', 2837465)->where('type', ContactType::Entity->value);
        });

        Saloon::mockClient()->assertSentInOrder([
            LoginApiUser::class,
            GetRecord::class,
            GetClientCredentialsTokenRequest::class,
            GetClientCredentialsTokenRequest::class,
            function (CreateEntityContactRequest $request) {
                expect($request)->toHaveHeader(RequestHeader::MyCrmOnBehalfOfUser, 12093487);

                AssertableJson::fromArray($request->body()->all())
                    ->where('type', EntityType::Company->value)
                    ->where('allocatedAdviserId', 12093487)
                    ->where('businessNumber', null)
                    ->where('companyNumber', null)
                    ->where('industryCode', null)
                    ->where('email', 'widget.testing@nodifi.test')
                    ->where('phoneNumber', '0498765432')
                    ->where('notes', null)
                    ->where('addresses', []);

                return true;
            },
        ]);
    });

    it('can update an existing account contact in mycrm from a nodificrm contact', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            GetRecord::class => MockResponse::make([
                'Id' => '0019200000jDcahAAC',
                'EntityType__c' => 'Company',
                'MyCRM_ID__c' => '384756',
                'Email__c' => 'widget.updates@nodifi.test',
                'Phone' => '0498765432',
                'AccountName__c' => 'Widget Updates Pty Limited',
                'BusinessName__c' => 'Updating Widgets',
                'Owner' => [
                    'NodifiUserId__c' => 1033915807815364608,
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            UpdateEntityContactRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0019200000jDcahAAC',
            'type' => SalesforceObject::Account->value,
        ])->assertNoContent();

        Saloon::mockClient()->assertSentInOrder([
            LoginApiUser::class,
            GetRecord::class,
            GetClientCredentialsTokenRequest::class,
            GetClientCredentialsTokenRequest::class,
            function (UpdateEntityContactRequest $request) {
                expect($request)->toHaveHeader(RequestHeader::MyCrmOnBehalfOfUser, 12093487);

                AssertableJson::fromArray($request->body()->all())
                    ->where('businessNumber', null)
                    ->where('companyNumber', null)
                    ->where('industryCode', null)
                    ->where('email', 'widget.updates@nodifi.test')
                    ->where('phoneNumber', '0498765432')
                    ->where('notes', null);

                return true;
            },
        ]);
    });

    it('returns errors from mycrm in a more consumable manner', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000lVvn4AAC',
                        'MyCRMID__c' => null,
                        'Email' => 'new.broker@nodifi.test',
                        'Phone' => '0498765432',
                        'FirstName' => 'New',
                        'MiddleName' => 'Test',
                        'LastName' => '',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => [
                            'totalSize' => 0,
                            'records' => [],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            CreatePersonContactRequest::class => MockResponse::make([
                'type' => 'https://tools.ietf.org/html/rfc9110#section-15.5.1',
                'title' => 'Validation Error',
                'status' => 400,
                'detail' => 'LastName is required',
            ], status: 400),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
        ])->assertBadRequest()->assertJson(function (AssertableJson $json) {
            $json->where('message', 'Validation Error: LastName is required');
        });
    });

    it('dispatches ContactCreated event when creating a new person', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        Event::fake([
            ContactCreated::class,
        ]);

        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000lVvn4AAC',
                        'MyCRMID__c' => null,
                        'Email' => 'event.test@nodifi.test',
                        'Phone' => '',
                        'MobilePhone' => '0498765432',
                        'FirstName' => 'Event',
                        'MiddleName' => 'Test',
                        'LastName' => 'User',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => [
                            'totalSize' => 0,
                            'records' => [],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                            'BrokerGroupId__c' => (string) $brokerGroup->id,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            CreatePersonContactRequest::class => MockResponse::make([
                'personId' => 29384756,
                'type' => ContactType::Person->value,
            ]),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
        ])->assertCreated();

        Event::assertDispatched(ContactCreated::class, function ($event) {
            return $event->contact->id === '0039200000lVvn4AAC'
                && $event->contact->firstName === 'Event'
                && $event->contact->lastName === 'User';
        });
    });

    it('dispatches ContactUpdated event when updating an existing person', function () {
        $brokerGroup = Group::factory()->nodifiCrm()->create();

        Event::fake([
            ContactUpdated::class,
        ]);

        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000lVvn4AAC',
                        'MyCRMID__c' => '102938475',
                        'Email' => 'update.event@nodifi.test',
                        'Phone' => '',
                        'MobilePhone' => '0498765432',
                        'FirstName' => 'Updated',
                        'MiddleName' => 'Event',
                        'LastName' => 'User',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => [
                            'totalSize' => 0,
                            'records' => [],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                            'BrokerGroupId__c' => (string) $brokerGroup->id,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            UpdatePersonContactRequest::class => MockResponse::make(status: 204),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
        ])->assertNoContent();

        Event::assertDispatched(ContactUpdated::class, function ($event) {
            return $event->contact->id === '0039200000lVvn4AAC'
                && $event->contact->firstName === 'Updated'
                && $event->contact->lastName === 'User';
        });
    });

    it('does not create Individual records for NewCRM groups', function () {
        $newCrmGroup = Group::factory()->newcrm()->create();

        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000NEWCRM',
                        'MyCRMID__c' => null,
                        'Email' => 'newcrm@example.test',
                        'Phone' => '',
                        'MobilePhone' => '0412345678',
                        'FirstName' => 'NewCRM',
                        'MiddleName' => 'Test',
                        'LastName' => 'User',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => [
                            'totalSize' => 0,
                            'records' => [],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                            'BrokerGroupId__c' => (string) $newCrmGroup->id,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            CreatePersonContactRequest::class => MockResponse::make([
                'personId' => 29384756,
                'type' => ContactType::Person->value,
            ]),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        // MyCRM sync should succeed
        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000NEWCRM',
            'type' => SalesforceObject::Contact->value,
        ])->assertCreated();

        // But no Individual should be created
        assertDatabaseMissing('individuals', [
            'external_id' => '0039200000NEWCRM',
        ]);
    });

    it('does not create Individual records for MyCRM groups', function () {
        $myCrmGroup = Group::factory()->mycrm()->create();

        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000MYCRM',
                        'MyCRMID__c' => null,
                        'Email' => 'mycrm@example.test',
                        'Phone' => '',
                        'MobilePhone' => '0412345678',
                        'FirstName' => 'MyCRM',
                        'MiddleName' => 'Test',
                        'LastName' => 'User',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => [
                            'totalSize' => 0,
                            'records' => [],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                            'BrokerGroupId__c' => (string) $myCrmGroup->id,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            CreatePersonContactRequest::class => MockResponse::make([
                'personId' => 29384756,
                'type' => ContactType::Person->value,
            ]),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()->active()->create([
            'id' => 1033915807815364608,
            'mycrm_id' => 12093487,
        ]);

        // MyCRM sync should succeed
        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000MYCRM',
            'type' => SalesforceObject::Contact->value,
        ])->assertCreated();

        // But no Individual should be created
        assertDatabaseMissing('individuals', [
            'external_id' => '0039200000MYCRM',
        ]);
    });

    it('creates Individual records for NodifiCRM groups', function () {
        $nodifiCrmGroup = Group::factory()->nodifiCrm()->create();

        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'instance_url' => 'https://salesforce.test',
                'access_token' => 'salesforce_access_token',
            ]),
            ExecuteQuery::class => MockResponse::make([
                'totalSize' => 1,
                'records' => [
                    [
                        'Id' => '0039200000NODIFICRM',
                        'MyCRMID__c' => null,
                        'Email' => 'nodificrm@example.test',
                        'Phone' => '',
                        'MobilePhone' => '0412345678',
                        'FirstName' => 'NodifiCRM',
                        'MiddleName' => 'Test',
                        'LastName' => 'User',
                        'Birthdate' => '1990-01-02',
                        'Title' => 'Principal',
                        'HasOptedOutOfEmail' => false,
                        'CampaignMembers' => [
                            'totalSize' => 0,
                            'records' => [],
                        ],
                        'Owner' => [
                            'NodifiUserId__c' => 1033915807815364608,
                            'BrokerGroupId__c' => (string) $nodifiCrmGroup->id,
                        ],
                    ],
                ],
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            CreatePersonContactRequest::class => MockResponse::make([
                'personId' => 29384756,
                'type' => ContactType::Person->value,
            ]),
            UpdatePersonSegmentationRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        User::factory()
            ->active()
            ->for($nodifiCrmGroup, 'defaultGroup')
            ->hasAttached($nodifiCrmGroup)
            ->create([
                'id' => 1033915807815364608,
                'mycrm_id' => 12093487,
            ]);

        // MyCRM sync should succeed
        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000NODIFICRM',
            'type' => SalesforceObject::Contact->value,
        ])->assertCreated();

        // AND Individual should be created
        $individual = Individual::firstWhere('external_id', '0039200000NODIFICRM');

        expect($individual)
            ->not->toBeNull()
            ->external_id->toBe('0039200000NODIFICRM')
            ->first_name->toBe('NodifiCRM')
            ->last_name->toBe('User');
    });
});
