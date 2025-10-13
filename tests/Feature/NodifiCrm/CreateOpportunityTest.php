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
use Illuminate\Support\Facades\Queue;
use Mockery\MockInterface;
use Tests\Concerns\MocksSnowflakes;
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
        'services.salesforce_nodificrm.record_types.finance_opportunity' => 'finance-opportunity-id',
    ]);

    $this->withWorker(1)->withSequence(1)->mockSnowflakes();
});

it('does not push a opportunity to NodifiCRM if not for a hub using NodifiCRM', function () {
    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldNotHaveBeenCalled();
    });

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

    PushApplicationToNodifiCrm::dispatchSync($application);
});

it('throws an exception if unable to create an assister submission for the co-pilot', function () {
    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldNotHaveBeenCalled();
    });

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

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '{$this->owner->id}' AND IsActive = true")->andReturn([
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
        ]);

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

        $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE NodifiID__c = '420' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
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
        ]);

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
        ]);

        $mock->shouldReceive('sobjects')->with('Account/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => [
                'RecordTypeId' => '0059200000B4ZbxAAG',
                'EntityType__c' => 'Company',
                'AgreementType__c' => 'LMG',
                'Type' => 'MyCRM',
                'OwnerId' => '0059200000B4ZbxAAF',
                'Name' => 'My Group',
                'Email__c' => null,
                'Phone' => null,
                'BusinessName__c' => 'My Group',
                'BillingState' => null,
                'IsIntroducer__c' => true,
                'NodifiID__c' => '420',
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
                'Email' => 'distinguished.introducer@lmgaf.test',
                'OtherState' => null,
                'AccountId' => '0059200000B4ZbxAAG',
                'IsIntroducer__c' => true,
                'NodifiID__c' => '885043203943370752',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Opportunity/NodifiApplicationExternalID__c/885042140821524480')->andReturnNull();

        $mock->shouldReceive('sobjects')->with('Opportunity', [
            'method' => 'POST',
            'body' => [
                'Name' => 'Partner Industries',
                'NodifiApplication__c' => '885042140821524480',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'Introducer__c' => '0059200000B4ZbxAAG',
                'IntroducerAccount__c' => '0059200000B4ZbxAAG',
                'PreferredLoanAmount__c' => 10_000,
                'FinanceForBusinessUse__c' => 'Yes',
                'Lender__c' => null,
                'Amount' => 3_000,
                'NetAmountFinanced__c' => 10_000,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
                'LoanTerm__c' => 12,
                'BalloonAmount__c' => 5_000,
                'BrokerGroupID__c' => '196608000000135168',
                'ReferralType__c' => 'Co-Pilot',
                'CloseDate' => '2024-07-26',
                'RecordTypeId' => 'finance-opportunity-id',
                'LeadSource' => 'Referral - Asset Finance Exchange',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);
    });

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
        return $job->application->is($application) && $job->opportunityId === '0059200000B4ZbxAAG';
    });

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        return $job->data->opportunity === '0059200000B4ZbxAAG';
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

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '{$this->owner->id}' AND IsActive = true")->andReturn([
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
        ]);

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

        $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE NodifiID__c = '420' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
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
        ]);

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
        ]);

        $mock->shouldReceive('sobjects')->with('Account/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => [
                'RecordTypeId' => '0059200000B4ZbxAAG',
                'EntityType__c' => 'Company',
                'AgreementType__c' => 'LMG',
                'Type' => 'MyCRM',
                'OwnerId' => '0059200000B4ZbxAAF',
                'Name' => 'My Group',
                'Email__c' => null,
                'Phone' => null,
                'BusinessName__c' => 'My Group',
                'BillingState' => null,
                'IsIntroducer__c' => true,
                'NodifiID__c' => '420',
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
                'Email' => 'distinguished.introducer@lmgaf.test',
                'OtherState' => null,
                'AccountId' => '0059200000B4ZbxAAG',
                'IsIntroducer__c' => true,
                'NodifiID__c' => '885043203943370752',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Opportunity', [
            'method' => 'POST',
            'body' => [
                'Name' => 'Partner Industries',
                'NodifiApplication__c' => '885042140821524480',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'Introducer__c' => '0059200000B4ZbxAAG',
                'IntroducerAccount__c' => '0059200000B4ZbxAAG',
                'PreferredLoanAmount__c' => 10_000,
                'FinanceForBusinessUse__c' => 'Yes',
                'Lender__c' => null,
                'Amount' => 3_000,
                'NetAmountFinanced__c' => 10_000,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
                'LoanTerm__c' => 12,
                'BalloonAmount__c' => 5_000,
                'BrokerGroupID__c' => '196608000000135168',
                'ReferralType__c' => 'Co-Pilot',
                'CloseDate' => '2024-07-26',
                'RecordTypeId' => 'finance-opportunity-id',
                'LeadSource' => 'Referral - Asset Finance Exchange',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);
    });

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
        return $job->application->is($application) && $job->opportunityId === '0059200000B4ZbxAAG';
    });

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        return $job->data->opportunity === '0059200000B4ZbxAAG';
    });

    expect($application->assisterSubmissions()->count())
        ->toBe(1)
        ->and($application->assisterSubmissions()->first())
        ->external_reference->toBe('0059200000B4ZbxAAG');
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

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '{$this->owner->id}' AND IsActive = true")->andReturn([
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
        ]);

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

        $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE NodifiID__c = '420' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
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
        ]);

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
        ]);

        $mock->shouldReceive('sobjects')->with('Account/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => [
                'RecordTypeId' => '0059200000B4ZbxAAG',
                'EntityType__c' => 'Company',
                'AgreementType__c' => 'LMG',
                'Type' => 'MyCRM',
                'OwnerId' => '0059200000B4ZbxAAF',
                'Name' => 'My Group',
                'Email__c' => null,
                'Phone' => null,
                'BusinessName__c' => 'My Group',
                'BillingState' => null,
                'IsIntroducer__c' => true,
                'NodifiID__c' => '420',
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
                'Email' => 'distinguished.introducer@lmgaf.test',
                'OtherState' => null,
                'AccountId' => '0059200000B4ZbxAAG',
                'IsIntroducer__c' => true,
                'NodifiID__c' => '885043203943370752',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Opportunity', [
            'method' => 'POST',
            'body' => [
                'Name' => 'Partner Industries',
                'NodifiApplication__c' => '885042140821524480',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'Introducer__c' => '0059200000B4ZbxAAG',
                'IntroducerAccount__c' => '0059200000B4ZbxAAG',
                'PreferredLoanAmount__c' => 35_000,
                'FinanceForBusinessUse__c' => 'No',
                'Lender__c' => null,
                'Amount' => 2_644,
                'NetAmountFinanced__c' => 39_000,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
                'LoanTerm__c' => 60,
                'BalloonAmount__c' => 2_000,
                'BrokerGroupID__c' => '196608000000135168',
                'ReferralType__c' => 'Tick n Flick',
                'CloseDate' => '2024-07-26',
                'RecordTypeId' => 'finance-opportunity-id',
                'LeadSource' => 'Referral - Asset Finance Exchange',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);
    });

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
        return $job->application->is($application) && $job->opportunityId === '0059200000B4ZbxAAG';
    });
    Queue::assertNotPushed(SyncApplicationEntities::class);

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        return $job->data->opportunity === '0059200000B4ZbxAAG';
    });

    expect($application->assisterSubmissions()->count())
        ->toBe(0);

    expect($application->lead->nodifi_crm_reference)->toBe('0059200000B4ZbxAAG');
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

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('query')->with("SELECT Id FROM User WHERE NodifiUserId__c = '{$this->owner->id}' AND IsActive = true")->andReturn([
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
        ]);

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

        $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE NodifiID__c = '420' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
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
        ]);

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
        ]);

        $mock->shouldReceive('sobjects')->with('Account/0059200000B4ZbxAAG', [
            'method' => 'PATCH',
            'body' => [
                'RecordTypeId' => '0059200000B4ZbxAAG',
                'EntityType__c' => 'Company',
                'AgreementType__c' => 'LMG',
                'Type' => 'MyCRM',
                'OwnerId' => '0059200000B4ZbxAAF',
                'Name' => 'My Group',
                'Email__c' => null,
                'Phone' => null,
                'BusinessName__c' => 'My Group',
                'BillingState' => null,
                'IsIntroducer__c' => true,
                'NodifiID__c' => '420',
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
                'Email' => 'distinguished.introducer@lmgaf.test',
                'OtherState' => null,
                'AccountId' => '0059200000B4ZbxAAG',
                'IsIntroducer__c' => true,
                'NodifiID__c' => '885043203943370752',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);

        $mock->shouldReceive('sobjects')->with('Opportunity', [
            'method' => 'POST',
            'body' => [
                'Name' => 'Partner Industries',
                'NodifiApplication__c' => '885042140821524480',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'Introducer__c' => '0059200000B4ZbxAAG',
                'IntroducerAccount__c' => '0059200000B4ZbxAAG',
                'PreferredLoanAmount__c' => 35_000,
                'FinanceForBusinessUse__c' => 'Yes',
                'Lender__c' => null,
                'Amount' => 2_644,
                'NetAmountFinanced__c' => 39_000,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
                'LoanTerm__c' => 60,
                'BalloonAmount__c' => 2_000,
                'BrokerGroupID__c' => '196608000000135168',
                'ReferralType__c' => 'Tick n Flick',
                'CloseDate' => '2024-07-26',
                'RecordTypeId' => 'finance-opportunity-id',
                'LeadSource' => 'Referral - Asset Finance Exchange',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);
    });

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
        return $job->application->is($application) && $job->opportunityId === '0059200000B4ZbxAAG';
    });
    Queue::assertNotPushed(SyncApplicationIndividuals::class);

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        return $job->data->opportunity === '0059200000B4ZbxAAG';
    });

    expect($application->assisterSubmissions()->count())
        ->toBe(0);

    expect($application->lead->nodifi_crm_reference)->toBe('0059200000B4ZbxAAG');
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

    $this->mockForrest(function (MockInterface $mock) {
        $mock->shouldReceive('sobjects')->with('Opportunity', [
            'method' => 'POST',
            'body' => [
                'Name' => 'Partner Industries',
                'NodifiApplication__c' => '885042140821524480',
                'NodifiApplicationExternalID__c' => '885042140821524480',
                'Introducer__c' => null,
                'IntroducerAccount__c' => null,
                'PreferredLoanAmount__c' => 35_000,
                'FinanceForBusinessUse__c' => 'Yes',
                'Lender__c' => null,
                'Amount' => 2_644,
                'NetAmountFinanced__c' => 39_000,
                'StageName' => 'Draft',
                'SubStage__c' => 'Active',
                'LoanTerm__c' => 60,
                'BalloonAmount__c' => 2_000,
                'BrokerGroupID__c' => '196608000000135168',
                'ReferralType__c' => null,
                'CloseDate' => '2024-07-26',
                'RecordTypeId' => 'finance-opportunity-id',
                'LeadSource' => 'Webform - NodifiCX',
            ],
        ])->andReturn([
            'success' => true,
            'id' => '0059200000B4ZbxAAG',
        ]);
    });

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
        return $job->application->is($application) && $job->opportunityId === '0059200000B4ZbxAAG';
    });
    Queue::assertNotPushed(SyncApplicationIndividuals::class);

    Queue::assertPushed(PushAttributionToNodifiCRM::class, function ($job) {
        return $job->data->opportunity === '0059200000B4ZbxAAG';
    });

    expect($application->assisterSubmissions()->count())
        ->toBe(0);

    expect($application->lead->nodifi_crm_reference)->toBe('0059200000B4ZbxAAG');
});
