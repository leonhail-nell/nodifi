<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\AuState;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\Note;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\Form;
use App\NodifiCRM\Jobs\PushAttributionToNodifiCRM;
use App\NodifiCRM\Jobs\PushLeadToNodifiCrm;
use App\NodifiCRM\Jobs\SyncApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncIntroducer;
use App\NodifiCRM\Jobs\SyncNoteToNodifiCrm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use App\Salesforce\Actions\CreateLeadAction;
use App\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord;
use myoutdeskllc\SalesforcePhp\Requests\SObjects\UpdateRecord;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksSnowflakes;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(TenantedTestCase::class, MocksSnowflakes::class)
    ->group('SalesforceNodifiCrm');

beforeEach(function () {
    test()->travelTo('2024-06-26 12:50:00');

    config(['bits.epoch' => test()->now()]);

    $this->withoutDefer();

    $this->withWorker(1)->withSequence(1)->mockSnowflakes();
});

it('pushes a lead into salesforce', function () {
    Queue::fake([
        PushAttributionToNodifiCRM::class,
        SyncTRODataToNodifiCrm::class,
        SyncApplicationToNodifiCrm::class,
        CreateFoldersForApplication::class,
        SyncNoteToNodifiCrm::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::fixture('salesforce/user/query_by_id'),
        CreateRecord::class => MockResponse::fixture('salesforce/lead/create_success'),
    ]);

    $owner = User::factory()->create([
        'id' => '885043203943370752',
        'first_name' => 'Distinguished',
        'last_name' => 'Introducer',
        'email' => 'distinguished.introducer@lmgaf.test',
    ]);

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
    ]);

    $application = Application::factory()->create([
        'id' => '885042140821524480',
        'owner_user_id' => $owner->id,
    ]);

    $application->forceFill(['group_id' => $group->id])->save();

    Lead::factory()->withoutApplication()->create([
        'id' => 135173,
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'person_1_address_1_state' => null,
        'application_id' => $application->id,
    ]);

    assertDatabaseHas(Lead::class, [
        'nodifi_crm_reference' => '00Q9200000AvOPgAAN',
    ]);
});

it('doesnt push a lead to NodifiCRM if associated to specific forms', function (Form $form) {
    Queue::fake([
        CreateFoldersForApplication::class,
        PushLeadToNodifiCrm::class,
    ]);

    Lead::factory()->nodifiCrm()->create([
        'form' => (string) $form,
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
    ]);

    Queue::assertNotPushed(PushLeadToNodifiCrm::class);
})->with([
    'NodifiCRM Form' => [
        fn () => Form::nodifiCRM(),
    ],
    ' MyCrm CoPilot Form' => [
        fn () => Form::myCrmCoPilot(),
    ],
    'AFX CoPilot Form' => [
        fn () => Form::afxCoPilot(),
    ],
    'Loan Options Form' => [
        fn () => Form::loanOptions(),
    ],
]);

it('pushes a lead with no found owner user from SF', function (array $response) {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncApplicationToNodifiCrm::class,
    ]);

    // When user is not found, our action returns null and the job should log error and return early
    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => function (PendingRequest $request) use ($response) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            return MockResponse::make(match (true) {
                str_contains($query, 'FROM User') => $response,
                default => throw new RuntimeException("Unexpected query encountered: {$query}"),
            });
        },
        UpdateRecord::class => MockResponse::make([
            'id' => '0069200000ABC123',
            'success' => true,
        ]),
    ]);

    $owner = User::factory()->create([
        'id' => '885043203943370752',
        'first_name' => 'OwnerUser',
        'last_name' => 'NotFound',
        'email' => 'notfound.owneruser@lmgaf.test',
    ]);

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
    ]);

    $application = Application::factory()->create([
        'id' => '885042140821524480',
        'owner_user_id' => $owner->id,
    ]);

    $application->forceFill(['group_id' => $group->id])->save();

    Log::shouldReceive('error')->with('Could not identify Salesforce user for lead owner', Mockery::any())->once();

    Lead::factory()->withoutApplication()->create([
        'id' => 135170,
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'person_1_address_1_state' => null,
        'application_id' => $application->id,
        'purchase_1_purchase_price' => 50000,
    ]);

    // Lead should not get a CRM reference since the job exits early when user not found
    assertDatabaseHas(Lead::class, [
        'application_id' => $application->id,
        'nodifi_crm_reference' => null,
    ]);
})->with([
    'No users found' => [
        [
            'totalSize' => 0,
            'done' => true,
            'records' => [],
        ],
    ],
    'No query response' => [
        [],
    ],
    'Too many query results' => [
        [
            'totalSize' => 2,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAF',
                ],
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZtestF',
                    ],
                    'Id' => '0059200000B4ZtestF',
                ],
            ],
        ],
    ],
]);

it('will use the lead purchase price if there is not loan amount on the loan resource for Asset Finance Exchange', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        PushAttributionToNodifiCRM::class,
        SyncNoteToNodifiCrm::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::fixture('salesforce/user/query_by_id'),
        CreateRecord::class => MockResponse::fixture('salesforce/lead/create_success'),
    ]);

    $owner = User::factory()->create([
        'id' => '885043203943370752',
        'first_name' => 'Distinguished',
        'last_name' => 'Introducer',
        'email' => 'distinguished.introducer@ultimo.finance',
    ]);

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
    ]);

    $application = Application::factory()
        ->create([
            'id' => '885042140821524480',
            'owner_user_id' => $owner->id,
            'group_id' => $group->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'id' => 135173,
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::afxTickFlick()->value,
        'person_1_address_1_state' => null,
        'application_id' => $application->id,
    ]);

    assertDatabaseHas(Lead::class, [
        'nodifi_crm_reference' => '00Q9200000AvOPgAAN',
    ]);
});

it('will set the state value from the introducer for both the Account & Contact when from Asset Finance Exchange', function (
    ?AuState $expectedAccountState,
    ?AuState $expectedContactState,
) {
    Queue::fake([
        CreateFoldersForApplication::class,
        PushAttributionToNodifiCRM::class,
        SyncNoteToNodifiCrm::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            return match (true) {
                str_contains($query, 'FROM User') => MockResponse::fixture('salesforce/user/query_by_id'),
                str_contains($query, 'FROM RecordType') => MockResponse::fixture('salesforce/record_type/query_account_contact'),
                str_contains($query, 'FROM Account') => MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []]),
                str_contains($query, 'FROM Contact') => MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []]),
                default => throw new RuntimeException("Unexpected query encountered: {$query}"),
            };
        },
        UpdateRecord::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\SObjects\UpdateRecord */
            $request = $request->getRequest();

            return match ($request->resolveEndpoint()) {
                'sobjects/Account' => MockResponse::fixture('salesforce/account/update_success'),
                'sobjects/Contact' => MockResponse::fixture('salesforce/contact/update_success'),
                default => throw new RuntimeException('Unexpected UpdateRecord endpoint: '.$request->resolveEndpoint()),
            };
        },
        CreateRecord::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord */
            $request = $request->getRequest();

            return match ($request->resolveEndpoint()) {
                'sobjects/Lead' => MockResponse::fixture('salesforce/lead/create_success'),
                'sobjects/Account' => MockResponse::fixture('salesforce/account/create_success'),
                'sobjects/Contact' => MockResponse::fixture('salesforce/contact/create_success'),
                default => throw new RuntimeException('Unexpected CreateRecord endpoint: '.$request->resolveEndpoint()),
            };
        },
    ]);

    $hub = ReferralHub::factory()->create();

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
        'name' => 'Default Group',
        'state' => $expectedAccountState?->value,
    ]);

    User::factory()
        ->hasAttached($group)
        ->groupAppManager()->active()
        ->referralAgreementExecutor()
        ->create([
            'first_name' => 'Old',
            'last_name' => 'Mate',
            'email' => 'old@mate.executor',
            'phone' => '0411111111',
            'default_group_id' => $group->id,
        ]);

    $owner = User::factory()
        ->hasAttached($group)
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@ultimo.finance',
            'default_group_id' => $group->id,
            'state' => $expectedContactState?->value,
        ]);

    $application = Application::factory()
        ->create([
            'id' => '885042140821524480',
            'owner_user_id' => $owner->id,
            'group_id' => $group->id,
            'referred_by_id' => $owner->id,
            'referred_to_id' => $hub->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'id' => '123456',
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::afxTickFlick()->value,
        'application_id' => $application->id,
        'person_1_address_1_state' => null,
    ]);

    assertDatabaseHas(Lead::class, [
        'nodifi_crm_reference' => '00Q9200000AvOPgAAN',
    ]);
})->with([
    'With both states set' => [
        AuState::VIC,
        AuState::NSW,
    ],
    'With both group and user states set to null' => [
        null,
        null,
    ],
]);

it('will append the purchase kind to the notes if the notes do not exists', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        PushAttributionToNodifiCRM::class,
        SyncNoteToNodifiCrm::class,
        SyncIntroducer::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            return match (true) {
                str_contains($query, 'FROM User') => MockResponse::fixture('salesforce/user/query_by_id'),
                str_contains($query, 'FROM Account') => MockResponse::fixture('salesforce/account/query_by_nodifi_id'),
                str_contains($query, 'FROM Contact') => MockResponse::fixture('salesforce/contact/query_by_nodifi_id'),
                default => throw new RuntimeException("Unexpected query encountered: {$query}"),
            };
        },
        CreateRecord::class => MockResponse::fixture('salesforce/lead/create_success'),
    ]);

    ReferralHub::factory()->create();

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
        'name' => 'Default Group',
        'state' => AuState::VIC->value,
    ]);

    $hubOwner = User::factory()
        ->hasAttached($group)
        ->groupAppManager()->active()
        ->referralAgreementExecutor()
        ->create([
            'first_name' => 'Old',
            'last_name' => 'Mate',
            'email' => 'old@mate.executor',
            'phone' => '0411111111',
            'default_group_id' => $group->id,
        ]);

    $introducer = User::factory()
        ->hasAttached($group)
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@ultimo.finance',
            'default_group_id' => $group->id,
            'state' => AuState::VIC->value,
        ]);

    $application = Application::factory()
        ->create([
            'id' => '885042140821524480',
            'owner_user_id' => $hubOwner->id,
            'group_id' => $group->id,
            'referred_by_id' => $introducer->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'id' => 135173,
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'purchase_1_kind' => Purchase::horseFloat()->value,
        'notes' => null,
        'form' => Form::afxTickFlick()->value,
        'application_id' => $application->id,
        'person_1_address_1_state' => null,
    ]);

    assertDatabaseHas(Lead::class, [
        'nodifi_crm_reference' => '00Q9200000AvOPgAAN',
    ]);

    assertDatabaseHas(Note::class, [
        'noteable_id' => $application->id,
        'noteable_type' => 'applications',
        'subject' => 'Submission Notes',
        'content' => sprintf('Loan Purpose: %s', Purchase::horseFloat()->label),
        'created_by_id' => $introducer->id,
    ]);

    Queue::assertPushed(SyncNoteToNodifiCrm::class, function (SyncNoteToNodifiCrm $job) {
        return $job->application->lead->nodifi_crm_reference === '00Q9200000AvOPgAAN'
            && $job->brokerNote->subject === 'Submission Notes'
            && $job->brokerNote->content === sprintf('Loan Purpose: %s', Purchase::horseFloat()->label);
    });

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function (PushAttributionToNodifiCRM $job) {
        return $job->data->lead === '00Q9200000AvOPgAAN';
    });
});

it('will not throw an undefined error if introducer default group has no referral agreement executor', function () {
    Queue::fake([
        PushAttributionToNodifiCRM::class,
        SyncTRODataToNodifiCrm::class,
        SyncApplicationToNodifiCrm::class,
        CreateFoldersForApplication::class,
        SyncNoteToNodifiCrm::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            return match (true) {
                str_contains($query, "NodifiUserId__c = '885043203943370752'") => MockResponse::make([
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
                str_contains($query, 'FROM User') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                            'Email' => 'distinguished.introducer@ultimo.finance',
                            'FirstName' => 'Distinguished',
                            'LastName' => 'Introducer',
                            'IsActive' => true,
                            'UserRole' => [
                                'attributes' => [
                                    'type' => 'UserRole',
                                    'url' => '/services/data/v61.0/sobjects/UserRole/00E920000027wkTEAQ',
                                ],
                                'Name' => 'System Administrator',
                            ],
                        ],
                    ],
                ]),
                str_contains($query, 'FROM RecordType') => MockResponse::fixture('salesforce/record_type/query_account_contact'),
                default => MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []]),
            };
        },
        UpdateRecord::class => fn (PendingRequest $request) => MockResponse::fixture(match (true) {
            str_contains($request->getRequest()->resolveEndpoint(), 'sobjects/Account') => 'salesforce/account/update_success',
            str_contains($request->getRequest()->resolveEndpoint(), 'sobjects/Contact') => 'salesforce/contact/update_success',
        }),
        CreateRecord::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord */
            $request = $request->getRequest();

            return match ($request->resolveEndpoint()) {
                'sobjects/Lead' => MockResponse::make([
                    'id' => 'abc123DEf',
                    'success' => true,
                    'errors' => [],
                ]),
                'sobjects/Account' => MockResponse::fixture('salesforce/account/create_success'),
                'sobjects/Contact' => MockResponse::fixture('salesforce/contact/create_success'),
                default => MockResponse::make([
                    'id' => 'default-id',
                    'success' => true,
                    'errors' => [],
                ]),
            };
        },
    ]);

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
        'name' => 'Default Group',
        'state' => AuState::VIC->value,
    ]);

    $user = User::factory()
        ->hasAttached($group)
        ->groupAppManager()->active()
        ->create([
            'first_name' => 'Old',
            'last_name' => 'Mate',
            'email' => 'old@mate.executor',
            'phone' => '0411111111',
            'default_group_id' => $group->id,
        ]);

    $owner = User::factory()
        ->hasAttached($group)
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => '0411111112',
            'email' => 'distinguished.introducer@ultimo.finance',
            'default_group_id' => $group->id,
            'state' => AuState::NSW->value,
        ]);

    $application = Application::factory()
        ->create([
            'id' => '885042140821524480',
            'owner_user_id' => $owner->id,
            'group_id' => $group->id,
            'referred_by_id' => $owner->id,
            'referred_to_id' => ReferralHub::factory()->create()->id,
        ]);

    $lead = Lead::factory()->withoutApplication()->create([
        'id' => '135173',
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::afxTickFlick()->value,
        'person_1_address_1_state' => null,
        'application_id' => $application->id,
    ]);

    expect($user->defaultGroup->referralAgreementExecutors()->first())->toBeNull();

    assertDatabaseHas(Lead::class, [
        'nodifi_crm_reference' => 'abc123DEf',
    ]);

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function (PushAttributionToNodifiCRM $job) {
        return $job->data->lead === 'abc123DEf';
    });
});

it('will use the nodificrm_id on an introducer user and group without triggering the sync introducer job if explicitly set in Nodifi', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        PushAttributionToNodifiCRM::class,
        SyncNoteToNodifiCrm::class,
        SyncIntroducer::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::fixture('salesforce/user/query_by_id'),
        CreateRecord::class => MockResponse::fixture('salesforce/lead/create_success'),
    ]);

    $introducer = User::factory()
        ->withDefaultGroup([
            'id' => '885043016017580033',
            'nodificrm_id' => '0059200000B4ZbxAAF',
        ])
        ->create([
            'id' => '885043203943370753',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'email' => 'distinguished.introducer@ultimo.finance',
            'nodificrm_id' => '0059200000B4ZbxAAF',
        ]);

    $referralHub = ReferralHub::factory()
        ->for($group = Group::factory()->nodifiCrm()->create([
            'id' => '885043016017580032',
            'name' => 'Default Group',
        ]))
        ->create();

    $owner = User::factory()
        ->hasAttached($group)
        ->groupAppManager()->active()
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Hub',
            'last_name' => 'Manager',
            'email' => 'hub@manager.com',
            'default_group_id' => $group->id,
        ]);

    $application = Application::factory()
        ->create([
            'id' => '885042140821524480',
            'owner_user_id' => $owner->id,
            'group_id' => $referralHub->group_id,
            'referred_by_id' => $introducer->id,
            'referred_to_id' => $referralHub->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'id' => '135174',
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::introducerPortalTickFlick()->value,
        'person_1_address_1_state' => null,
        'application_id' => $application->id,
    ]);

    assertDatabaseHas(Lead::class, [
        'nodifi_crm_reference' => '00Q9200000AvOPgAAN',
    ]);

    Queue::assertNotPushed(SyncIntroducer::class);
    Queue::assertPushed(PushAttributionToNodifiCRM::class, function (PushAttributionToNodifiCRM $job) {
        return $job->data->lead === '00Q9200000AvOPgAAN';
    });
});

it('will map the introducer contact details correctly', function (
    ?string $phone,
    array $contactKey,
) {
    Queue::fake([
        SyncNoteToNodifiCrm::class,
        CreateFoldersForApplication::class,
        PushAttributionToNodifiCRM::class,
    ]);

    $contactPayload = [
        'RecordTypeId' => '0059200000B4ZbxAAG',
        'OwnerId' => '0059200000B4ZbxAAF',
        'FirstName' => 'Distinguished',
        'LastName' => 'Introducer',
        'Email' => 'distinguished.introducer@ultimo.finance',
        'OtherState' => AuState::NSW->value,
        'AccountId' => '0059200000B4ZbxAAG',
        'IsIntroducer__c' => true,
        'NodifiID__c' => '885043203943370752',
    ];

    $expectedContactPayload = array_merge($contactKey, $contactPayload);

    Saloon::fake([
        LoginApiUser::class => MockResponse::make([
            'access_token' => 'fake_token',
            'instance_url' => 'https://fake.salesforce.com',
        ]),
        ExecuteQuery::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery */
            $request = $request->getRequest();

            $query = $request->defaultQuery()['q'] ?? null;

            return match (true) {
                str_contains($query, "NodifiUserId__c = '885043203943370752'") => MockResponse::make([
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
                str_contains($query, 'FROM User') => MockResponse::make([
                    'totalSize' => 1,
                    'done' => true,
                    'records' => [
                        [
                            'attributes' => [
                                'type' => 'User',
                                'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                            ],
                            'Id' => '0059200000B4ZbxAAF',
                            'Email' => 'distinguished.introducer@ultimo.finance',
                            'FirstName' => 'Distinguished',
                            'LastName' => 'Introducer',
                            'IsActive' => true,
                            'UserRole' => [
                                'attributes' => [
                                    'type' => 'UserRole',
                                    'url' => '/services/data/v61.0/sobjects/UserRole/00E920000027wkTEAQ',
                                ],
                                'Name' => 'System Administrator',
                            ],
                        ],
                    ],
                ]),
                str_contains($query, 'FROM RecordType') => MockResponse::fixture('salesforce/record_type/query_account_contact'),
                default => MockResponse::make(['totalSize' => 0, 'done' => true, 'records' => []]),
            };
        },
        'salesforce.test/services/data/v*/sobjects/Account*' => MockResponse::fixture('salesforce/account/update_success'),
        'salesforce.test/services/data/v*/sobjects/Contact*' => MockResponse::fixture('salesforce/contact/update_success'),
        CreateRecord::class => function (PendingRequest $request) {
            /** @var \myoutdeskllc\SalesforcePhp\Requests\SObjects\CreateRecord */
            $requestData = $request->getRequest();

            return match ($requestData->resolveEndpoint()) {
                'sobjects/Lead' => MockResponse::make([
                    'id' => 'abc123DEf',
                    'success' => true,
                    'errors' => [],
                ]),
                'sobjects/Account' => MockResponse::fixture('salesforce/account/create_success'),
                'sobjects/Contact' => MockResponse::fixture('salesforce/contact/create_success'),
                default => MockResponse::make([
                    'id' => 'default-id',
                    'success' => true,
                    'errors' => [],
                ]),
            };
        },
    ]);

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
        'name' => 'Default Group',
        'state' => AuState::VIC->value,
    ]);

    $user = User::factory()
        ->hasAttached($group)
        ->groupAppManager()->active()
        ->create([
            'first_name' => 'Old',
            'last_name' => 'Mate',
            'email' => 'old@mate.executor',
            'phone' => '0411111112',
            'default_group_id' => $group->id,
        ]);

    $owner = User::factory()
        ->hasAttached($group)
        ->create([
            'id' => '885043203943370752',
            'first_name' => 'Distinguished',
            'last_name' => 'Introducer',
            'phone' => $phone,
            'email' => 'distinguished.introducer@ultimo.finance',
            'default_group_id' => $group->id,
            'state' => AuState::NSW->value,
        ]);

    $application = Application::factory()
        ->create([
            'id' => '885042140821524480',
            'owner_user_id' => $owner->id,
            'group_id' => $group->id,
            'referred_by_id' => $owner->id,
            'referred_to_id' => ReferralHub::factory()->create()->id,
        ]);

    Lead::factory()->withoutApplication()->create([
        'id' => '135173',
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'purchase_1_purchase_price' => 32000,
        'form' => Form::afxTickFlick()->value,
        'person_1_address_1_state' => null,
        'application_id' => $application->id,
    ]);

    expect($user->defaultGroup->referralAgreementExecutors()->first())->toBeNull();

    assertDatabaseHas(Lead::class, [
        'nodifi_crm_reference' => 'abc123DEf',
    ]);

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function (PushAttributionToNodifiCRM $job) {
        return $job->data->lead === 'abc123DEf';
    });
})->with([
    'Valid AU Mobile Number' => [
        '0411111112',
        ['MobilePhone' => '0411111112'],
    ],
    'Landline without Mobile Number' => [
        '0211111112',
        ['Phone' => '0211111112'],
    ],
    'Phone is null' => [
        null,
        [],
    ],
    'Phone has area code' => [
        '+61 450 142 515',
        ['MobilePhone' => '0450142515'],
    ],
    'Landline Phone has area code' => [
        '08 8234 1012',
        ['Phone' => '0882341012'],
    ],
]);

it('formats phone numbers correctly', function (string $leadMobile, ?string $leadOtherPhone, array $expectedAttributes) {
    Queue::fake([
        PushAttributionToNodifiCRM::class,
        SyncTRODataToNodifiCrm::class,
        SyncApplicationToNodifiCrm::class,
        CreateFoldersForApplication::class,
        SyncNoteToNodifiCrm::class,
    ]);

    Saloon::fake([
        LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ExecuteQuery::class => MockResponse::fixture('salesforce/user/query_by_id'),
        CreateRecord::class => MockResponse::fixture('salesforce/lead/create_success'),
    ]);

    $this->mock(CreateLeadAction::class, function ($mock) use ($expectedAttributes) {
        $mock
            ->shouldReceive('__invoke')
            ->once()
            ->with(Mockery::on(fn (array $attributes) => count(array_intersect($expectedAttributes, $attributes)) === count($expectedAttributes))
            );
    });

    $owner = User::factory()->create([
        'id' => '885043203943370752',
        'first_name' => 'Distinguished',
        'last_name' => 'Introducer',
        'email' => 'distinguished.introducer@lmgaf.test',
    ]);

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
    ]);

    $application = Application::factory()->create([
        'id' => '885042140821524480',
        'owner_user_id' => $owner->id,
    ]);

    $application->forceFill(['group_id' => $group->id])->save();

    // This triggers the call to `PushLeadToNodifiCrm` via Observers
    Lead::factory()->withoutApplication()->create([
        'id' => 135173,
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => $leadMobile,
        'person_1_other_phone' => $leadOtherPhone,
        'person_1_address_1_state' => null,
        'application_id' => $application->id,
    ]);
})->with([
    'basic country prefix' => [
        '61400000000',
        '61400000000',
        ['MobilePhone' => '0400000000', 'Phone' => '0400000000'],
    ],
    'country prefix' => [
        '+61400000000',
        '+61400000000',
        ['MobilePhone' => '0400000000', 'Phone' => '0400000000'],
    ],
]);
