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
use App\User;
use Illuminate\Support\Facades\Queue;
use Mockery\MockInterface;
use Tests\Concerns\MocksSnowflakes;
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

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '885043203943370752' AND IsActive = true")->andReturn([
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
        ])->once();

        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'NodifiLead__c' => '135170',
                'NodifiApplication__c' => '885042140821524480',
                'BrokerGroupId__c' => '885043016017580032',
                'LoanType__c' => 'Asset Finance',
                'Email' => 'lorenza.ruecker@example.net',
                'FinanceForBusinessUse__c' => 'No',
                'IndividualEmail__c' => 'lorenza.ruecker@example.net',
                'FirstName' => 'Lorenza',
                'LastName' => 'Ruecker',
                'MobilePhone' => '0400000000',
                'IndividualFirstName__c' => 'Lorenza',
                'IndividualLastName__c' => 'Ruecker',
                'IndividualMobilePhone__c' => '0400000000',
                'LeadType__c' => 'Individual',
                'PreferredLoanAmount__c' => 50000,
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'LeadSource' => 'Referral - Private Introducer',
                'IsIntegration__c' => true,
            ],
        ])->once()->andReturn([
            'id' => 'abc123DEf',
            'success' => true,
        ]);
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

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'person_1_address_1_state' => null,
        'application_id' => $application->id,
    ]);

    assertDatabaseHas(Lead::class, [
        'nodifi_crm_reference' => 'abc123DEf',
    ]);
});

it('doesnt push a lead to NodifiCRM if associated to specific forms', function (Form $form) {
    Queue::fake([
        CreateFoldersForApplication::class,
        PushLeadToNodifiCrm::class,
    ]);

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldNotHaveBeenCalled();
    });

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

it('pushes a lead with no found owner user from SF', function (array $query) {
    Queue::fake([
        SyncTRODataToNodifiCrm::class,
        SyncApplicationToNodifiCrm::class,
        CreateFoldersForApplication::class,
    ]);

    $this->mockForrest(function (MockInterface $mock) use ($query) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '885043203943370752' AND IsActive = true")->andReturn($query)->once();

        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'NodifiLead__c' => '135170',
                'NodifiApplication__c' => '885042140821524480',
                'BrokerGroupId__c' => '885043016017580032',
                'LoanType__c' => 'Asset Finance',
                'Email' => 'lorenza.ruecker@example.net',
                'FinanceForBusinessUse__c' => 'No',
                'IndividualEmail__c' => 'lorenza.ruecker@example.net',
                'FirstName' => 'Lorenza',
                'LastName' => 'Ruecker',
                'MobilePhone' => '0400000000',
                'IndividualFirstName__c' => 'Lorenza',
                'IndividualLastName__c' => 'Ruecker',
                'IndividualMobilePhone__c' => '0400000000',
                'LeadType__c' => 'Individual',
                'PreferredLoanAmount__c' => 50000.0,
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'LeadSource' => 'Referral - Private Introducer',
                'IsIntegration__c' => true,
            ],
        ])->once();
    });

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

    Lead::factory()->withoutApplication()->create([
        'finance_for_business_purposes' => 'No',
        'person_1_email' => 'lorenza.ruecker@example.net',
        'person_1_first_name' => 'Lorenza',
        'person_1_last_name' => 'Ruecker',
        'person_1_mobile' => '0400000000',
        'person_1_address_1_state' => null,
        'application_id' => $application->id,
        'purchase_1_purchase_price' => 50000,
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

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '885043203943370752' AND IsActive = true")->andReturn([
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
        ])->once();

        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'NodifiLead__c' => '135169',
                'NodifiApplication__c' => '885042140821524480',
                'BrokerGroupId__c' => '885043016017580032',
                'LoanType__c' => 'Asset Finance',
                'Email' => 'lorenza.ruecker@example.net',
                'FinanceForBusinessUse__c' => 'No',
                'IndividualEmail__c' => 'lorenza.ruecker@example.net',
                'FirstName' => 'Lorenza',
                'LastName' => 'Ruecker',
                'MobilePhone' => '0400000000',
                'IndividualFirstName__c' => 'Lorenza',
                'IndividualLastName__c' => 'Ruecker',
                'IndividualMobilePhone__c' => '0400000000',
                'LeadType__c' => 'Individual',
                'PreferredLoanAmount__c' => '32000.0',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'LeadSource' => 'Referral - Asset Finance Exchange',
                'ReferralType__c' => 'Tick n Flick',
                'IsIntegration__c' => true,
            ],
        ])->once()->andReturn([
            'id' => 'abc123DEf',
            'success' => true,
        ]);
    });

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
        'nodifi_crm_reference' => 'abc123DEf',
    ]);
});

it('will set the state value from the introducer for both the Account & Contact when from Asset Finance Exchange', function (?AuState $expectedAccountState, ?AuState $expectedContactState) {
    Queue::fake([
        CreateFoldersForApplication::class,
        PushAttributionToNodifiCRM::class,
        SyncNoteToNodifiCrm::class,
    ]);

    $this->mockForrest(function (MockInterface $mock) use ($expectedAccountState, $expectedContactState) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '885043203943370752' AND IsActive = true")->andReturn([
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
        ])->once();

        $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE sObjectType = 'Account' OR sObjectType = 'Contact'")->andReturn([
            'totalSize' => 2,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAG',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                    'Name' => 'Contact',
                    'SobjectType' => 'Contact',
                ],
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAG',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                    'Name' => 'Organisation',
                    'SobjectType' => 'Account',
                ],
            ],
        ]);

        $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE NodifiID__c = '885043016017580032' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                ],
            ],
        ])->once();

        $mock->shouldReceive('query')->with("SELECT Id FROM Contact WHERE NodifiID__c = '885043203943370752' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                ],
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('Account/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => [
                'RecordTypeId' => '0059200000B4ZbxAAG',
                'EntityType__c' => 'Company',
                'AgreementType__c' => 'LMG',
                'Type' => 'AFX',
                'OwnerId' => '0059200000B4ZbxAAF',
                'Name' => 'Default Group',
                'Email__c' => 'old@mate.executor',
                'Phone' => '0411111111',
                'BusinessName__c' => 'Default Group',
                'BillingState' => $expectedAccountState?->value,
                'IsIntroducer__c' => true,
                'NodifiID__c' => '885043016017580032',
                'LMG_ServicePlanName__c' => null,
                'LMG_ServicePlanCode__c' => null,
                'LMG_EnterpriseId__c' => null,
                'CoPilot_Processing__c' => false,
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Contact/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => [
                'RecordTypeId' => '0059200000B4ZbxAAG',
                'OwnerId' => '0059200000B4ZbxAAF',
                'FirstName' => 'Distinguished',
                'LastName' => 'Introducer',
                'MobilePhone' => '0411111112',
                'Email' => 'distinguished.introducer@ultimo.finance',
                'OtherState' => $expectedContactState?->value,
                'AccountId' => '0059200000B4ZbxAAG',
                'IsIntroducer__c' => true,
                'NodifiID__c' => '885043203943370752',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'NodifiLead__c' => '123456',
                'NodifiApplication__c' => '885042140821524480',
                'BrokerGroupId__c' => '885043016017580032',
                'LoanType__c' => 'Asset Finance',
                'Email' => 'lorenza.ruecker@example.net',
                'FinanceForBusinessUse__c' => 'No',
                'IndividualEmail__c' => 'lorenza.ruecker@example.net',
                'FirstName' => 'Lorenza',
                'LastName' => 'Ruecker',
                'MobilePhone' => '0400000000',
                'IndividualFirstName__c' => 'Lorenza',
                'IndividualLastName__c' => 'Ruecker',
                'IndividualMobilePhone__c' => '0400000000',
                'LeadType__c' => 'Individual',
                'PreferredLoanAmount__c' => '32000.0',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'LeadSource' => 'Referral - Asset Finance Exchange',
                'IntroducerAccount__c' => '0059200000B4ZbxAAG',
                'Introducer__c' => '0059200000B4ZbxAAG',
                'ReferralType__c' => 'Tick n Flick',
                'IsIntegration__c' => true,
            ],
        ])->andReturn([
            'id' => 'abc123DEf',
            'success' => true,
        ]);
    });

    $hub = ReferralHub::factory()->create();

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
        'name' => 'Default Group',
        'state' => $expectedAccountState?->value,
    ]);

    User::factory()
        ->hasAttached($group)
        ->groupAppManager()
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
        'nodifi_crm_reference' => 'abc123DEf',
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

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '135172' AND IsActive = true")->andReturn([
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
        ])->once();

        $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE NodifiID__c = '885043016017580032' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                ],
            ],
        ])->once();

        $mock->shouldReceive('query')->with("SELECT Id FROM Contact WHERE NodifiID__c = '885043203943370752' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                ],
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'NodifiLead__c' => '135173',
                'NodifiApplication__c' => '885042140821524480',
                'BrokerGroupId__c' => '885043016017580032',
                'LoanType__c' => 'Asset Finance',
                'Email' => 'lorenza.ruecker@example.net',
                'FinanceForBusinessUse__c' => 'No',
                'IndividualEmail__c' => 'lorenza.ruecker@example.net',
                'FirstName' => 'Lorenza',
                'LastName' => 'Ruecker',
                'MobilePhone' => '0400000000',
                'IndividualFirstName__c' => 'Lorenza',
                'IndividualLastName__c' => 'Ruecker',
                'IndividualMobilePhone__c' => '0400000000',
                'LeadType__c' => 'Individual',
                'PreferredLoanAmount__c' => '32000.0',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'LeadSource' => 'Referral - Asset Finance Exchange',
                'ReferralType__c' => 'Tick n Flick',
                'IsIntegration__c' => true,
                'IntroducerAccount__c' => '0059200000B4ZbxAAG',
                'Introducer__c' => '0059200000B4ZbxAAG',
            ],
        ])->once()->andReturn([
            'id' => 'abc123DEf',
            'success' => true,
        ]);
    });

    ReferralHub::factory()->create();

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
        'name' => 'Default Group',
        'state' => AuState::VIC->value,
    ]);

    $hubOwner = User::factory()
        ->hasAttached($group)
        ->groupAppManager()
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
        'id' => '135173',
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
        'nodifi_crm_reference' => 'abc123DEf',
    ]);

    assertDatabaseHas(Note::class, [
        'application_id' => $application->id,
        'subject' => 'Submission Notes',
        'content' => sprintf('Loan Purpose: %s', Purchase::horseFloat()->label),
        'created_by_id' => $introducer->id,
    ]);

    Queue::assertPushed(SyncNoteToNodifiCrm::class, function (SyncNoteToNodifiCrm $job) {
        return $job->application->lead->nodifi_crm_reference === 'abc123DEf'
            && $job->brokerNote->subject === 'Submission Notes'
            && $job->brokerNote->content === sprintf('Loan Purpose: %s', Purchase::horseFloat()->label);
    });

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function (PushAttributionToNodifiCRM $job) {
        return $job->data->lead === 'abc123DEf';
    });
});

it('will not throw an undefined error if introducer default group has no referral agreement executor', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        SyncNoteToNodifiCrm::class,
        PushAttributionToNodifiCRM::class,
    ]);

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '885043203943370752' AND IsActive = true")->andReturn([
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
        ])->once();

        $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE sObjectType = 'Account' OR sObjectType = 'Contact'")->andReturn([
            'totalSize' => 2,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAG',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                    'Name' => 'Contact',
                    'SobjectType' => 'Contact',
                ],
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAG',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                    'Name' => 'Organisation',
                    'SobjectType' => 'Account',
                ],
            ],
        ]);

        $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE NodifiID__c = '885043016017580032' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                ],
            ],
        ])->once();

        $mock->shouldReceive('query')->with("SELECT Id FROM Contact WHERE NodifiID__c = '885043203943370752' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                ],
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('Account/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => [
                'RecordTypeId' => '0059200000B4ZbxAAG',
                'EntityType__c' => 'Company',
                'AgreementType__c' => 'LMG',
                'Type' => 'AFX',
                'OwnerId' => '0059200000B4ZbxAAF',
                'Name' => 'Default Group',
                'Email__c' => null,
                'Phone' => null,
                'BusinessName__c' => 'Default Group',
                'BillingState' => AuState::VIC?->value,
                'IsIntroducer__c' => true,
                'NodifiID__c' => '885043016017580032',
                'LMG_ServicePlanName__c' => null,
                'LMG_ServicePlanCode__c' => null,
                'LMG_EnterpriseId__c' => null,
                'CoPilot_Processing__c' => false,
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Contact/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => [
                'RecordTypeId' => '0059200000B4ZbxAAG',
                'OwnerId' => '0059200000B4ZbxAAF',
                'FirstName' => 'Distinguished',
                'LastName' => 'Introducer',
                'MobilePhone' => '0411111112',
                'Email' => 'distinguished.introducer@ultimo.finance',
                'OtherState' => AuState::NSW->value,
                'AccountId' => '0059200000B4ZbxAAG',
                'IsIntroducer__c' => true,
                'NodifiID__c' => '885043203943370752',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'NodifiLead__c' => '135173',
                'NodifiApplication__c' => '885042140821524480',
                'BrokerGroupId__c' => '885043016017580032',
                'LoanType__c' => 'Asset Finance',
                'Email' => 'lorenza.ruecker@example.net',
                'FinanceForBusinessUse__c' => 'No',
                'IndividualEmail__c' => 'lorenza.ruecker@example.net',
                'FirstName' => 'Lorenza',
                'LastName' => 'Ruecker',
                'MobilePhone' => '0400000000',
                'IndividualFirstName__c' => 'Lorenza',
                'IndividualLastName__c' => 'Ruecker',
                'IndividualMobilePhone__c' => '0400000000',
                'LeadType__c' => 'Individual',
                'PreferredLoanAmount__c' => '32000.0',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'LeadSource' => 'Referral - Asset Finance Exchange',
                'IntroducerAccount__c' => '0059200000B4ZbxAAG',
                'Introducer__c' => '0059200000B4ZbxAAG',
                'ReferralType__c' => 'Tick n Flick',
                'IsIntegration__c' => true,
            ],
        ])->andReturn([
            'id' => 'abc123DEf',
            'success' => true,
        ]);
    });

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
        'name' => 'Default Group',
        'state' => AuState::VIC->value,
    ]);

    $user = User::factory()
        ->hasAttached($group)
        ->groupAppManager()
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
});

it('will use the nodificrm_id on an introducer user and group without triggering the sync introducer job if explicitly set in Nodifi', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
        PushAttributionToNodifiCRM::class,
        SyncNoteToNodifiCrm::class,
        SyncIntroducer::class,
    ]);

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '885043203943370752' AND IsActive = true")->andReturn([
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
        ])->once();

        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'NodifiLead__c' => '135174',
                'NodifiApplication__c' => '885042140821524480',
                'BrokerGroupId__c' => '885043016017580032',
                'LoanType__c' => 'Asset Finance',
                'Email' => 'lorenza.ruecker@example.net',
                'FinanceForBusinessUse__c' => 'No',
                'IndividualEmail__c' => 'lorenza.ruecker@example.net',
                'FirstName' => 'Lorenza',
                'LastName' => 'Ruecker',
                'MobilePhone' => '0400000000',
                'IndividualFirstName__c' => 'Lorenza',
                'IndividualLastName__c' => 'Ruecker',
                'IndividualMobilePhone__c' => '0400000000',
                'LeadType__c' => 'Individual',
                'PreferredLoanAmount__c' => '32000.0',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'LeadSource' => 'Referral - Private Introducer',
                'ReferralType__c' => 'Tick n Flick',
                'IsIntegration__c' => true,
                'IntroducerAccount__c' => '0059200000B4ZbxAAF',
                'Introducer__c' => '0059200000B4ZbxAAF',
            ],
        ])->once()->andReturn([
            'id' => 'abc123DEf',
            'success' => true,
        ]);
    });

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
        ->groupAppManager()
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
        'nodifi_crm_reference' => 'abc123DEf',
    ]);

    Queue::assertNotPushed(SyncIntroducer::class);
    Queue::assertPushed(PushAttributionToNodifiCRM::class, function (PushAttributionToNodifiCRM $job) {
        return $job->data->lead === 'abc123DEf';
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

    $this->mockForrest(function (MockInterface $mock) use ($expectedContactPayload) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '885043203943370752' AND IsActive = true")->andReturn([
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
        ])->once();

        $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE sObjectType = 'Account' OR sObjectType = 'Contact'")->andReturn([
            'totalSize' => 2,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAG',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                    'Name' => 'Contact',
                    'SobjectType' => 'Contact',
                ],
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAG',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                    'Name' => 'Organisation',
                    'SobjectType' => 'Account',
                ],
            ],
        ]);

        $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE NodifiID__c = '885043016017580032' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                ],
            ],
        ])->once();

        $mock->shouldReceive('query')->with("SELECT Id FROM Contact WHERE NodifiID__c = '885043203943370752' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
            'totalSize' => 1,
            'done' => true,
            'records' => [
                [
                    'attributes' => [
                        'type' => 'User',
                        'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAF',
                    ],
                    'Id' => '0059200000B4ZbxAAG',
                ],
            ],
        ])->once();

        $mock->shouldReceive('sobjects')->with('Account/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => [
                'RecordTypeId' => '0059200000B4ZbxAAG',
                'EntityType__c' => 'Company',
                'AgreementType__c' => 'LMG',
                'Type' => 'AFX',
                'OwnerId' => '0059200000B4ZbxAAF',
                'Name' => 'Default Group',
                'Email__c' => null,
                'Phone' => null,
                'BusinessName__c' => 'Default Group',
                'BillingState' => AuState::VIC->value,
                'IsIntroducer__c' => true,
                'NodifiID__c' => '885043016017580032',
                'LMG_ServicePlanName__c' => null,
                'LMG_ServicePlanCode__c' => null,
                'LMG_EnterpriseId__c' => null,
                'CoPilot_Processing__c' => false,
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Contact/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => $expectedContactPayload,
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Lead', [
            'method' => 'POST',
            'body' => [
                'NodifiLead__c' => '135173',
                'NodifiApplication__c' => '885042140821524480',
                'BrokerGroupId__c' => '885043016017580032',
                'LoanType__c' => 'Asset Finance',
                'Email' => 'lorenza.ruecker@example.net',
                'FinanceForBusinessUse__c' => 'No',
                'IndividualEmail__c' => 'lorenza.ruecker@example.net',
                'FirstName' => 'Lorenza',
                'LastName' => 'Ruecker',
                'MobilePhone' => '0400000000',
                'IndividualFirstName__c' => 'Lorenza',
                'IndividualLastName__c' => 'Ruecker',
                'IndividualMobilePhone__c' => '0400000000',
                'LeadType__c' => 'Individual',
                'PreferredLoanAmount__c' => '32000.0',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'LeadSource' => 'Referral - Asset Finance Exchange',
                'IntroducerAccount__c' => '0059200000B4ZbxAAG',
                'Introducer__c' => '0059200000B4ZbxAAG',
                'ReferralType__c' => 'Tick n Flick',
                'IsIntegration__c' => true,
            ],
        ])->andReturn([
            'id' => 'abc123DEf',
            'success' => true,
        ]);
    });

    $group = Group::factory()->nodifiCrm()->create([
        'id' => '885043016017580032',
        'name' => 'Default Group',
        'state' => AuState::VIC->value,
    ]);

    $user = User::factory()
        ->hasAttached($group)
        ->groupAppManager()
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
