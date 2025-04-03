<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Application\SyncNodifiCrmContactWithMyCrmController;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Enums\EntityType;
use App\MyCRM\Requests\Contacts\CreateEntityContactRequest;
use App\MyCRM\Requests\Contacts\CreatePersonContactRequest;
use App\MyCRM\Requests\Contacts\UpdateEntityContactRequest;
use App\MyCRM\Requests\Contacts\UpdateEntitySegmentationRequest;
use App\MyCRM\Requests\Contacts\UpdatePersonContactRequest;
use App\MyCRM\Requests\Contacts\UpdatePersonSegmentationRequest;
use App\Salesforce\Enums\SalesforceObject;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\GetRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Http\Request;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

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

    it('requires the specified user id is active', function () {
        Passport::actingAs(test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.contacts.store'), [
            'userId' => User::factory()->inactive()->create()->id,
        ])->assertJsonValidationErrorFor('userId');
    });

    it('requires the specified user id has a mycrm account', function () {
        Passport::actingAs(test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.contacts.store'), [
            'userId' => User::factory()->active()->create([
                'mycrm_id' => null,
            ])->id,
        ])->assertJsonValidationErrorFor('userId');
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

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
            'userId' => User::factory()->active()->create([
                'mycrm_id' => 12093487,
            ])->id,
        ])->assertCreated()->assertJson(function (AssertableJson $json) {
            $json->where('id', 10293847)->where('type', ContactType::Person->value);
        });

        Saloon::assertSent(CreatePersonContactRequest::class);
        Saloon::assertSent(UpdatePersonSegmentationRequest::class);

        Saloon::assertSent(function (Request $request) {
            if ($request instanceof CreatePersonContactRequest) {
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
            } elseif ($request instanceof UpdatePersonSegmentationRequest) {
                AssertableJson::fromArray($request->body()->all())
                    ->has('categories', 1)
                    ->where('categories', ['Asset Finance: Business Newsletter']);
            }

            return true;
        });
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

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
            'userId' => User::factory()->active()->create([
                'mycrm_id' => 12093487,
            ])->id,
        ])->assertCreated()->assertJson(function (AssertableJson $json) {
            $json->where('id', 10293847)->where('type', ContactType::Person->value);
        });

        Saloon::assertSent(CreatePersonContactRequest::class);
        Saloon::assertSent(UpdatePersonSegmentationRequest::class);

        Saloon::assertSent(function (Request $request) {
            if ($request instanceof UpdatePersonSegmentationRequest) {
                AssertableJson::fromArray($request->body()->all())
                    ->has('categories', 0);
            }

            return true;
        });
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

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
            'userId' => User::factory()->active()->create([
                'mycrm_id' => 12093487,
            ])->id,
        ])->assertNoContent();

        Saloon::assertSent(UpdatePersonContactRequest::class);
        Saloon::assertSent(UpdatePersonSegmentationRequest::class);

        Saloon::assertSent(function (Request $request) {
            if ($request instanceof UpdatePersonContactRequest) {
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
            } elseif ($request instanceof UpdatePersonSegmentationRequest) {
                AssertableJson::fromArray($request->body()->all())
                    ->has('categories', 1)
                    ->where('categories', ['Asset Finance: Business Newsletter']);
            }

            return true;
        });
    });

    it('does not sync segmentation data when updating a contact if there are no campaign members', function () {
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

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
            'userId' => User::factory()->active()->create([
                'mycrm_id' => 12093487,
            ])->id,
        ])->assertNoContent();

        Saloon::assertSent(UpdatePersonContactRequest::class);
        Saloon::assertSent(UpdatePersonSegmentationRequest::class);

        Saloon::assertSent(function (Request $request) {
            if ($request instanceof UpdatePersonSegmentationRequest) {
                AssertableJson::fromArray($request->body()->all())
                    ->has('categories', 0);
            }

            return true;
        });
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

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0019200000jDcahAAC',
            'type' => SalesforceObject::Account->value,
            'userId' => User::factory()->active()->create([
                'mycrm_id' => 12093487,
            ])->id,
        ])->assertCreated()->assertJson(function (AssertableJson $json) {
            $json->where('id', 2837465)->where('type', ContactType::Entity->value);
        });

        Saloon::assertSent(CreateEntityContactRequest::class);
        Saloon::assertNotSent(UpdateEntitySegmentationRequest::class);

        Saloon::assertSent(function (Request $request) {
            if (! $request instanceof CreateEntityContactRequest) {
                return true;
            }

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
        });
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
            ]),
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'mycrm_access_token',
            ]),
            UpdateEntityContactRequest::class => MockResponse::make(status: 204),
        ]);

        Passport::actingAs(test()->resolveActor('user'));

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0019200000jDcahAAC',
            'type' => SalesforceObject::Account->value,
            'userId' => User::factory()->active()->create([
                'mycrm_id' => 12093487,
            ])->id,
        ])->assertNoContent();

        Saloon::assertSent(UpdateEntityContactRequest::class);
        Saloon::assertNotSent(UpdateEntitySegmentationRequest::class);

        Saloon::assertSent(function (Request $request) {
            if (! $request instanceof UpdateEntityContactRequest) {
                return true;
            }

            AssertableJson::fromArray($request->body()->all())
                ->where('businessNumber', null)
                ->where('companyNumber', null)
                ->where('industryCode', null)
                ->where('email', 'widget.updates@nodifi.test')
                ->where('phoneNumber', '0498765432')
                ->where('notes', null);
        });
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

        postJson(route('api.v2.salesforce.contacts.store'), [
            'id' => '0039200000lVvn4AAC',
            'type' => SalesforceObject::Contact->value,
            'userId' => User::factory()->active()->create([
                'mycrm_id' => 12093487,
            ])->id,
        ])->assertBadRequest()->assertJson(function (AssertableJson $json) {
            $json->where('message', 'Validation Error: LastName is required');
        });
    });
});
