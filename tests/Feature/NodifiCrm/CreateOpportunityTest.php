<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\Crm;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\Form;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\PushAttributionToNodifiCRM;
use App\NodifiCRM\Jobs\SyncApplicationEntities;
use App\NodifiCRM\Jobs\SyncApplicationIndividuals;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncNoteToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\GetRecord;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\UpdateRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksSnowflakes;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksSnowflakes::class)
    ->group('SalesforceNodifiCrm');

beforeEach(function () {
    test()->travelTo('2024-06-26 12:50:00');

    $this->coPilotHub = ReferralHub::factory()
        ->open()
        ->supportsCoPilots()
        ->withLoanType(ReferralHubLoanType::CommercialAsset)
        ->withLoanType(ReferralHubLoanType::BusinessFunding)
        ->for(Group::factory()->nodifiCrm()->withGroupAppManager()->create(['id' => '196608000000135168']))
        ->create([
            'name' => 'LMGAF Co-Pilot',
        ]);

    $this->owner = $this->coPilotHub->group->groupAppManagers()->first();
    $this->owner->update(['first_name' => 'Hub', 'last_name' => 'Owner']);

    config([
        'bits.epoch' => test()->now(),
        'services.salesforce.instances.nodificrm.record_types.finance_opportunity' => 'finance-opportunity-id',
    ]);

    $this->withWorker(1)->withSequence(1)->mockSnowflakes();
});

it('does not push a opportunity to NodifiCRM if not for a hub using NodifiCRM', function () {
    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
    ]);

    $this->coPilotHub
        ->group
        ->forceFill(['crm' => Crm::MyCRM])
        ->save();

    $introducer = User::factory()->create([
        'id' => '885043203943370752',
        'first_name' => 'Distinguished',
        'last_name' => 'Introducer',
        'email' => 'distinguished.introducer@lmgaf.test',
    ]);

    $application = Application::factory()->create([
        'id' => '885042140821524480',
        'owner_user_id' => $this->owner->id,
        'group_id' => $this->coPilotHub->group->id,
        'referred_by_id' => $introducer->id,
        'referred_to_id' => $this->coPilotHub->id,
    ]);

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'Yes',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::afxCoPilot()->value,
        'application_id' => $application->id,
    ]);

    Log::shouldReceive('info')->with('Application Owner does not use NodifiCRM, skipping push');

    PushApplicationToNodifiCrm::dispatchSync($application);

    Saloon::assertSentCount(1);
});

it('throws an exception if unable to create an assister submission for the co-pilot', function () {
    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
    ]);

    Assister::all()->each->delete();

    $introducer = User::factory()->create([
        'id' => '885043203943370752',
        'first_name' => 'Distinguished',
        'last_name' => 'Introducer',
        'email' => 'distinguished.introducer@lmgaf.test',
    ]);

    $application = Application::factory()->create([
        'id' => '885042140821524480',
        'owner_user_id' => $this->owner->id,
        'group_id' => $this->coPilotHub->group->id,
        'referred_by_id' => $introducer->id,
        'referred_to_id' => $this->coPilotHub->id,
    ]);

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'Yes',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::afxCoPilot()->value,
        'application_id' => $application->id,
    ]);

    PushApplicationToNodifiCrm::dispatchSync($application);
})->throws(RuntimeException::class, 'Assister for nodifi referral hub must exist to push co-pilot application.');

it('pushes a co-pilot application into NodifiCRM', function () {
    Queue::fake([
        SyncApplicationToNodifiCrm::class,
        SyncTRODataToNodifiCrm::class,
        SyncApplicationEntities::class,
        SyncNoteToNodifiCrm::class,
        CreateFoldersForApplication::class,
        PushAttributionToNodifiCRM::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => function (PendingRequest $pendingRequest) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $pendingRequest = $pendingRequest->getRequest();

            $query = $pendingRequest->defaultQuery()['q'] ?? null;

            return match (true) {
                // FindUserByEmailAction: This actually searches by NodifiUserId__c field
                str_contains($query, 'FROM User WHERE NodifiUserId__c =') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                        ],
                    ],
                ]),
                // FindUserByEmailAction: Also handle email-based queries
                str_contains($query, 'FROM User WHERE Email =') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                            'Email' => 'r6c5tBOx2d0URjDb@nodifi.test',
                            'FirstName' => 'Hub',
                            'LastName' => 'Owner',
                            'IsActive' => true,
                            'UserRole' => ['Name' => 'System Administrator'],
                        ],
                    ],
                ]),
                // GetRecordTypesAction: Get record types for Account and Contact
                str_contains($query, 'FROM RecordType WHERE SobjectType IN') => MockResponse::make([
                    'totalSize' => 2,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAG',
                            ],
                            'Id' => '0059200000B4ZbxAAG',
                            'Name' => 'Contact',
                            'DeveloperName' => 'Contact',
                            'SobjectType' => 'Contact',
                            'IsActive' => true,
                        ],
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAH',
                            ],
                            'Id' => '0059200000B4ZbxAAH',
                            'Name' => 'Organisation',
                            'DeveloperName' => 'Organisation',
                            'SobjectType' => 'Account',
                            'IsActive' => true,
                        ],
                    ],
                ]),
                // FindAccountAction: Check if account exists
                str_contains($query, 'FROM Account WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Account',
                                'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAI',
                            ],
                            'Id' => '0059200000B4ZbxAAI',
                        ],
                    ],
                ]),
                // FindContactAction: Check if contact exists
                str_contains($query, 'FROM Contact WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Contact',
                                'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAJ',
                            ],
                            'Id' => '0059200000B4ZbxAAJ',
                        ],
                    ],
                ]),
                // Default: return empty records
                default => MockResponse::make([
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ]),
            };
        },
        GetRecord::class => function (PendingRequest $pendingRequest) {
            $url = (string) $pendingRequest->getUri();

            return match (true) {
                // Mock Account retrieval after update
                str_contains($url, '/sobjects/Account/0059200000B4ZbxAAI') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAI',
                    'Name' => 'My Group',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                    'MyCRM_ID__c' => '420',
                    'Email__c' => null,
                    'EntityType__c' => null,
                    'Phone' => null,
                    'AccountName__c' => 'My Group',
                    'BusinessName__c' => null,
                    'BusinessAddress__c' => null,
                ]),
                // Mock Contact retrieval after update
                str_contains($url, '/sobjects/Contact/0059200000B4ZbxAAJ') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAJ',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                    'MyCRMID__c' => null,
                    'Email' => 'distinguished.introducer@lmgaf.test',
                    'Phone' => '0411111112',
                    'MobilePhone' => '0411111112',
                    'FirstName' => 'Distinguished',
                    'MiddleName' => null,
                    'LastName' => 'Introducer',
                    'Birthdate' => null,
                    'Title' => null,
                    'HasOptedOutOfEmail' => false,
                    'CampaignMembers' => ['records' => []],
                ]),
                default => MockResponse::make(['error' => 'No mock defined for this URL']),
            };
        },
        CreateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAK',
        ]),
        UpdateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAL',
        ]),
    ]);

    $introducer = User::factory()
        ->withDefaultGroup([
            'id' => 420,
            'crm' => Crm::MyCRM->value,
            'name' => 'My Group',
        ])
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@lmgaf.test',
        ]);

    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => 'Yes',
            'actual_required_loan_amount' => 10_000,
            'actual_total_amount_financed' => 10_000,
            'actual_balloon' => 5_000,
            'actual_term_months' => 12,
            'actual_broker_commission_inc_gst' => 3_000,
        ])->create([
            'id' => '885042140821524480',
            'name' => 'Partner Industries',
            'owner_user_id' => $this->owner->id,
            'group_id' => $this->coPilotHub->group->id,
            'referred_by_id' => $introducer->id,
            'referred_to_id' => $this->coPilotHub->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'Yes',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::afxCoPilot()->value,
        'application_id' => $application->id,
    ]);

    PushApplicationToNodifiCrm::dispatchSync($application->refresh());

    Queue::assertPushed(SyncApplicationEntities::class, function ($job) use ($application) {
        expect($job)
            ->application->is($application)->toBeTrue()
            ->opportunityId->toBe('0059200000B4ZbxAAK');

        return true;
    });

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        expect($job->data->opportunity)->toBe('0059200000B4ZbxAAK');

        return true;
    });

    expect($application->assisterSubmissions()->count())->toBe(1);
});

it('creates a co-pilot application into the hubs NodifiCRM and creates a assister submission if done successfully', function () {
    Queue::fake([
        PushAttributionToNodifiCRM::class,
        SyncApplicationToNodifiCrm::class,
        SyncTRODataToNodifiCrm::class,
        SyncApplicationEntities::class,
        SyncNoteToNodifiCrm::class,
        CreateFoldersForApplication::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => function (PendingRequest $pendingRequest) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $pendingRequest = $pendingRequest->getRequest();

            $query = $pendingRequest->defaultQuery()['q'] ?? null;

            return match (true) {
                // FindUserByNodifiIdAction: Get user by NodifiUserId__c
                str_contains($query, 'FROM User WHERE NodifiUserId__c =') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                        ],
                    ],
                ]),
                // FindUserByEmailAction: Also handle email-based queries
                str_contains($query, 'FROM User WHERE Email =') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                            'Email' => 'r6c5tBOx2d0URjDb@nodifi.test',
                            'FirstName' => 'Hub',
                            'LastName' => 'Owner',
                            'IsActive' => true,
                            'UserRole' => ['Name' => 'System Administrator'],
                        ],
                    ],
                ]),
                // GetRecordTypesAction: Get record types for Account and Contact
                str_contains($query, 'FROM RecordType WHERE SobjectType IN') => MockResponse::make([
                    'totalSize' => 2,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAG',
                            ],
                            'Id' => '0059200000B4ZbxAAG',
                            'Name' => 'Contact',
                            'DeveloperName' => 'Contact',
                            'SobjectType' => 'Contact',
                            'IsActive' => true,
                        ],
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAH',
                            ],
                            'Id' => '0059200000B4ZbxAAH',
                            'Name' => 'Organisation',
                            'DeveloperName' => 'Organisation',
                            'SobjectType' => 'Account',
                            'IsActive' => true,
                        ],
                    ],
                ]),
                // FindAccountAction: Check if account exists
                str_contains($query, 'FROM Account WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Account',
                                'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAI',
                            ],
                            'Id' => '0059200000B4ZbxAAI',
                        ],
                    ],
                ]),
                // FindContactAction: Check if contact exists
                str_contains($query, 'FROM Contact WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Contact',
                                'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAJ',
                            ],
                            'Id' => '0059200000B4ZbxAAJ',
                        ],
                    ],
                ]),
                // Default: return empty records
                default => MockResponse::make([
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ])
            };
        },
        GetRecord::class => function (PendingRequest $pendingRequest) {
            $url = (string) $pendingRequest->getUri();

            return match (true) {
                // Mock Account retrieval after update
                str_contains($url, '/sobjects/Account/0059200000B4ZbxAAI') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAI',
                    'Name' => 'My Group',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                    'MyCRM_ID__c' => '420',
                    'Email__c' => null,
                    'EntityType__c' => null,
                    'Phone' => null,
                    'AccountName__c' => 'My Group',
                    'BusinessName__c' => null,
                    'BusinessAddress__c' => null,
                ]),
                // Mock Contact retrieval after update
                str_contains($url, '/sobjects/Contact/0059200000B4ZbxAAJ') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAJ',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                    'MyCRMID__c' => null,
                    'Email' => 'distinguished.introducer@lmgaf.test',
                    'Phone' => '0411111112',
                    'MobilePhone' => '0411111112',
                    'FirstName' => 'Distinguished',
                    'MiddleName' => null,
                    'LastName' => 'Introducer',
                    'Birthdate' => null,
                    'Title' => null,
                    'HasOptedOutOfEmail' => false,
                    'CampaignMembers' => ['records' => []],
                ]),
                default => MockResponse::make(['error' => 'No mock defined for this URL'])
            };
        },
        CreateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAK',
        ]),
        UpdateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAL',
        ]),
    ]);

    $introducer = User::factory()
        ->withDefaultGroup([
            'id' => 420,
            'crm' => Crm::MyCRM->value,
            'name' => 'My Group',
        ])
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@lmgaf.test',
        ]);

    $application = Application::factory()
        ->withLoan([
            'finance_for_business_purposes' => 'Yes',
            'actual_required_loan_amount' => 10_000,
            'actual_total_amount_financed' => 10_000,
            'actual_balloon' => 5_000,
            'actual_term_months' => 12,
            'actual_broker_commission_inc_gst' => 3_000,
        ])
        ->create([
            'id' => '885042140821524480',
            'name' => 'Partner Industries',
            'owner_user_id' => $this->owner->id,
            'group_id' => $this->coPilotHub->group->id,
            'referred_by_id' => $introducer->id,
            'referred_to_id' => $this->coPilotHub->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'Yes',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::afxCoPilot()->value,
        'application_id' => $application->id,
    ]);

    PushApplicationToNodifiCrm::dispatchSync($application->refresh());

    Queue::assertPushed(SyncApplicationEntities::class, function ($job) use ($application) {
        expect($job)
            ->application->is($application)->toBeTrue()
            ->opportunityId->toBe('0059200000B4ZbxAAK');

        return true;
    });

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        expect($job->data->opportunity)->toBe('0059200000B4ZbxAAK');

        return true;
    });

    expect($application->assisterSubmissions()->count())
        ->toBe(1)
        ->and($application->assisterSubmissions()->first())
        ->external_reference->toBe('0059200000B4ZbxAAK');
});

it('creates an opportunity in NodifiCRM when comes through as a MyCRM consumer tick flick and sync relevant individuals on application', function () {
    Queue::fake([
        PushAttributionToNodifiCRM::class,
        SyncApplicationToNodifiCrm::class,
        SyncTRODataToNodifiCrm::class,
        SyncApplicationIndividuals::class,
        SyncApplicationEntities::class,
        SyncNoteToNodifiCrm::class,
        CreateFoldersForApplication::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => function (PendingRequest $pendingRequest) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $pendingRequest = $pendingRequest->getRequest();

            $query = $pendingRequest->defaultQuery()['q'] ?? null;

            return match (true) {
                // FindUserByNodifiIdAction: Get user by NodifiUserId__c
                str_contains($query, 'FROM User WHERE NodifiUserId__c =') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                        ],
                    ],
                ]),
                // FindUserByEmailAction: Also handle email-based queries
                str_contains($query, 'FROM User WHERE Email =') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                            'Email' => 'r6c5tBOx2d0URjDb@nodifi.test',
                            'FirstName' => 'Hub',
                            'LastName' => 'Owner',
                            'IsActive' => true,
                            'UserRole' => ['Name' => 'System Administrator'],
                        ],
                    ],
                ]),
                // GetRecordTypesAction: Get record types for Account and Contact
                str_contains($query, 'FROM RecordType WHERE SobjectType IN') => MockResponse::make([
                    'totalSize' => 2,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAG',
                            ],
                            'Id' => '0059200000B4ZbxAAG',
                            'Name' => 'Contact',
                            'DeveloperName' => 'Contact',
                            'SobjectType' => 'Contact',
                            'IsActive' => true,
                        ],
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAH',
                            ],
                            'Id' => '0059200000B4ZbxAAH',
                            'Name' => 'Organisation',
                            'DeveloperName' => 'Organisation',
                            'SobjectType' => 'Account',
                            'IsActive' => true,
                        ],
                    ],
                ]),
                // FindAccountAction: Check if account exists
                str_contains($query, 'FROM Account WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Account',
                                'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAI',
                            ],
                            'Id' => '0059200000B4ZbxAAI',
                        ],
                    ],
                ]),
                // FindContactAction: Check if contact exists
                str_contains($query, 'FROM Contact WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Contact',
                                'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAJ',
                            ],
                            'Id' => '0059200000B4ZbxAAJ',
                        ],
                    ],
                ]),
                // Default: return empty records
                default => MockResponse::make([
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ])
            };
        },
        GetRecord::class => function (PendingRequest $pendingRequest) {
            $url = (string) $pendingRequest->getUri();

            return match (true) {
                // Mock Account retrieval after update
                str_contains($url, '/sobjects/Account/0059200000B4ZbxAAI') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAI',
                    'Name' => 'My Group',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                    'MyCRM_ID__c' => '420',
                    'Email__c' => null,
                    'EntityType__c' => null,
                    'Phone' => null,
                    'AccountName__c' => 'My Group',
                    'BusinessName__c' => null,
                    'BusinessAddress__c' => null,
                ]),
                // Mock Contact retrieval after update
                str_contains($url, '/sobjects/Contact/0059200000B4ZbxAAJ') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAJ',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                    'MyCRMID__c' => null,
                    'Email' => 'distinguished.introducer@lmgaf.test',
                    'Phone' => '0411111112',
                    'MobilePhone' => '0411111112',
                    'FirstName' => 'Distinguished',
                    'MiddleName' => null,
                    'LastName' => 'Introducer',
                    'Birthdate' => null,
                    'Title' => null,
                    'HasOptedOutOfEmail' => false,
                    'CampaignMembers' => ['records' => []],
                ]),
                default => MockResponse::make(['error' => 'No mock defined for this URL'])
            };
        },
        CreateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAK',
        ]),
        UpdateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAL',
        ]),
    ]);

    $introducer = User::factory()
        ->withDefaultGroup([
            'id' => 420,
            'crm' => Crm::MyCRM->value,
            'name' => 'My Group',
        ])
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@lmgaf.test',
        ]);

    $application = Application::factory()
        ->consumerIndividualNbs()
        ->createQuietly([
            'id' => '885042140821524480',
            'name' => 'Partner Industries',
            'owner_user_id' => $this->owner->id,
            'group_id' => $this->coPilotHub->group->id,
            'referred_by_id' => $introducer->id,
            'referred_to_id' => $this->coPilotHub->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'jane.smith@example.net',
        'person_1_first_name' => 'Jane',
        'person_1_last_name' => 'Smith',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::myCrmTickFlick()->value,
        'application_id' => $application->id,
    ]);

    PushApplicationToNodifiCrm::dispatchSync($application->refresh());

    Queue::assertPushed(SyncApplicationIndividuals::class, function ($job) use ($application) {
        expect($job)
            ->application->is($application)->toBeTrue()
            ->opportunityId->toBe('0059200000B4ZbxAAK');

        return true;
    });
    Queue::assertNotPushed(SyncApplicationEntities::class);

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        expect($job->data->opportunity)->toBe('0059200000B4ZbxAAK');

        return true;
    });

    expect($application->assisterSubmissions()->count())
        ->toBe(0);

    expect($application->lead->nodifi_crm_reference)->toBe('0059200000B4ZbxAAK');
});

it('creates an opportunity in NodifiCRM when comes through as a MyCRM commercial tick flick and sync relevant entities on application', function () {
    Queue::fake([
        PushAttributionToNodifiCRM::class,
        SyncApplicationToNodifiCrm::class,
        SyncTRODataToNodifiCrm::class,
        SyncApplicationIndividuals::class,
        SyncApplicationEntities::class,
        SyncNoteToNodifiCrm::class,
        CreateFoldersForApplication::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => function ($pendingRequest) {
            $query = $pendingRequest->query()->get('q', '');

            return match (true) {
                // FindUserByNodifiIdAction: Get user by NodifiUserId__c
                str_contains($query, 'FROM User WHERE NodifiUserId__c =') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                        ],
                    ],
                ]),
                // FindUserByEmailAction: Also handle email-based queries
                str_contains($query, 'FROM User WHERE Email =') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                        ],
                    ],
                ]),
                // GetRecordTypesAction: Get record types for Account and Contact
                str_contains($query, 'FROM RecordType WHERE SobjectType IN') => MockResponse::make([
                    'totalSize' => 2,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAG',
                            ],
                            'Id' => '0059200000B4ZbxAAG',
                            'Name' => 'Contact',
                            'SobjectType' => 'Contact',
                        ],
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAH',
                            ],
                            'Id' => '0059200000B4ZbxAAH',
                            'Name' => 'Organisation',
                            'SobjectType' => 'Account',
                        ],
                    ],
                ]),
                // FindAccountAction: Check if account exists
                str_contains($query, 'FROM Account WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Account',
                                'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAI',
                            ],
                            'Id' => '0059200000B4ZbxAAI',
                        ],
                    ],
                ]),
                // FindContactAction: Check if contact exists
                str_contains($query, 'FROM Contact WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Contact',
                                'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAJ',
                            ],
                            'Id' => '0059200000B4ZbxAAJ',
                        ],
                    ],
                ]),
                // Default: return empty records
                default => MockResponse::make([
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ])
            };
        },
        CreateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAK',
        ]),
        UpdateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAL',
        ]),
        GetRecord::class => function (PendingRequest $pendingRequest) {
            $url = (string) $pendingRequest->getUri();

            return match (true) {
                // Mock Account retrieval after update
                str_contains($url, '/sobjects/Account/0059200000B4ZbxAAI') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAI',
                    'Name' => 'My Group',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                    'MyCRM_ID__c' => '420',
                    'Email__c' => null,
                    'EntityType__c' => null,
                    'Phone' => null,
                    'AccountName__c' => 'My Group',
                    'BusinessName__c' => null,
                    'BusinessAddress__c' => null,
                ]),
                // Mock Contact retrieval after update
                str_contains($url, '/sobjects/Contact/0059200000B4ZbxAAJ') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAJ',
                    'FirstName' => 'Jane',
                    'LastName' => 'Smith',
                    'Email' => 'jane.smith@example.net',
                    'MobilePhone' => '0400000000',
                    'AccountId' => '0059200000B4ZbxAAI',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                ]),
                // Default empty response
                default => MockResponse::make([])
            };
        },
    ]);

    $introducer = User::factory()
        ->withDefaultGroup([
            'id' => 420,
            'crm' => Crm::MyCRM->value,
            'name' => 'My Group',
        ])
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@lmgaf.test',
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->createQuietly([
            'id' => '885042140821524480',
            'name' => 'Partner Industries',
            'owner_user_id' => $this->owner->id,
            'group_id' => $this->coPilotHub->group->id,
            'referred_by_id' => $introducer->id,
            'referred_to_id' => $this->coPilotHub->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'jane.smith@example.net',
        'person_1_first_name' => 'Jane',
        'person_1_last_name' => 'Smith',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::myCrmTickFlick()->value,
        'application_id' => $application->id,
    ]);

    PushApplicationToNodifiCrm::dispatchSync($application->refresh());

    Queue::assertPushed(SyncApplicationEntities::class, function ($job) use ($application) {
        expect($job)
            ->application->is($application)->toBeTrue()
            ->opportunityId->toBe('0059200000B4ZbxAAK');

        return true;
    });
    Queue::assertNotPushed(SyncApplicationIndividuals::class);

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        expect($job->data->opportunity)->toBe('0059200000B4ZbxAAK');

        return true;
    });

    expect($application->assisterSubmissions()->count())
        ->toBe(0);

    expect($application->lead->nodifi_crm_reference)->toBe('0059200000B4ZbxAAK');
});

it('creates an opportunity in NodifiCRM when comes through as a Loan Options without an introducer', function () {
    Queue::fake([
        PushAttributionToNodifiCRM::class,
        SyncApplicationToNodifiCrm::class,
        SyncTRODataToNodifiCrm::class,
        SyncApplicationIndividuals::class,
        SyncApplicationEntities::class,
        SyncNoteToNodifiCrm::class,
        CreateFoldersForApplication::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        CreateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]),
        ExecuteQuery::class => function ($pendingRequest) {
            $query = $pendingRequest->query()->get('q', '');

            return match (true) {
                // FindUserByNodifiIdAction: Get user by NodifiUserId__c
                str_contains($query, 'FROM User WHERE NodifiUserId__c =') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                        ],
                    ],
                ]),
                // GetRecordTypesAction: Get record types for Account and Contact
                str_contains($query, 'FROM RecordType WHERE SobjectType IN') => MockResponse::make([
                    'totalSize' => 2,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAG',
                            ],
                            'Id' => '0059200000B4ZbxAAG',
                            'Name' => 'Contact',
                            'SobjectType' => 'Contact',
                        ],
                        [
                            'attributes' => [
                                'type' => 'RecordType',
                                'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAH',
                            ],
                            'Id' => '0059200000B4ZbxAAH',
                            'Name' => 'Organisation',
                            'SobjectType' => 'Account',
                        ],
                    ],
                ]),
                // FindAccountAction: Check if account exists
                str_contains($query, 'FROM Account WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Account',
                                'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAI',
                            ],
                            'Id' => '0059200000B4ZbxAAI',
                        ],
                    ],
                ]),
                // FindContactAction: Check if contact exists
                str_contains($query, 'FROM Contact WHERE') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'Contact',
                                'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAJ',
                            ],
                            'Id' => '0059200000B4ZbxAAJ',
                        ],
                    ],
                ]),
                // Default: return empty records
                default => MockResponse::make([
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ])
            };
        },
        UpdateRecord::class => MockResponse::make([
            'success' => true,
            'id' => '0059200000B4ZbxAAL',
        ]),
        GetRecord::class => function (PendingRequest $pendingRequest) {
            $url = (string) $pendingRequest->getUri();

            return match (true) {
                // Mock Account retrieval after update
                str_contains($url, '/sobjects/Account/0059200000B4ZbxAAI') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAI',
                    'Name' => 'My Group',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                    'MyCRM_ID__c' => '420',
                    'Email__c' => null,
                    'EntityType__c' => null,
                    'Phone' => null,
                    'AccountName__c' => 'My Group',
                    'BusinessName__c' => null,
                    'BusinessAddress__c' => null,
                ]),
                // Mock Contact retrieval after update
                str_contains($url, '/sobjects/Contact/0059200000B4ZbxAAJ') => MockResponse::make([
                    'Id' => '0059200000B4ZbxAAJ',
                    'FirstName' => 'Jane',
                    'LastName' => 'Smith',
                    'Email' => 'jane.smith@example.net',
                    'MobilePhone' => '0400000000',
                    'AccountId' => '0059200000B4ZbxAAI',
                    'Owner' => ['NodifiUserId__c' => '930805815705735168'],
                ]),
                // Default empty response
                default => MockResponse::make([])
            };
        },
    ]);

    $introducer = User::factory()
        ->withDefaultGroup([
            'id' => 420,
            'crm' => Crm::MyCRM->value,
            'name' => 'My Group',
        ])
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@lmgaf.test',
        ]);

    $application = Application::factory()
        ->commercialEntity()
        ->createQuietly([
            'id' => '885042140821524480',
            'name' => 'Partner Industries',
            'owner_user_id' => $this->owner->id,
            'group_id' => $this->coPilotHub->group->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'jane.smith@example.net',
        'person_1_first_name' => 'Jane',
        'person_1_last_name' => 'Smith',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::loanOptions()->value,
        'application_id' => $application->id,
    ]);

    PushApplicationToNodifiCrm::dispatchSync($application->refresh());

    Queue::assertPushed(SyncApplicationEntities::class, function ($job) use ($application) {
        expect($job)
            ->application->is($application)->toBeTrue()
            ->opportunityId->toBe('0059200000B4ZbxAAG');

        return true;
    });
    Queue::assertNotPushed(SyncApplicationIndividuals::class);

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        expect($job->data->opportunity)->toBe('0059200000B4ZbxAAG');

        return true;
    });

    expect($application->assisterSubmissions()->count())
        ->toBe(0);

    expect($application->lead->nodifi_crm_reference)->toBe('0059200000B4ZbxAAG');
});

it('prevents syncing the opportunity if the referred to hub does not have an group app manager', function () {
    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
    ]);

    $hubWithoutGam = ReferralHub::factory()
        ->open()
        ->supportsCoPilots()
        ->withLoanType(ReferralHubLoanType::CommercialAsset)
        ->for(Group::factory()->nodifiCrm()->create()) // Group without GAM
        ->create([
            'name' => 'Hub Without GAM',
        ]);

    $introducer = User::factory()->create([
        'id' => '885043203943370752',
        'first_name' => 'Distinguished',
        'last_name' => 'Introducer',
        'email' => 'distinguished.introducer@lmgaf.test',
    ]);

    $application = Application::factory()->create([
        'id' => '885042140821524480',
        'owner_user_id' => $this->owner->id,
        'group_id' => $this->coPilotHub->group->id,
        'referred_by_id' => $introducer->id,
        'referred_to_id' => $hubWithoutGam->id,
    ]);

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'Yes',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::afxCoPilot()->value,
        'application_id' => $application->id,
    ]);

    PushApplicationToNodifiCrm::dispatchSync($application);
})->throws(RuntimeException::class, 'Referred Application requires Group App Manager on referral hub group');
