<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\LeadSource;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\Form;
use App\PositiveSalaryPackaging\Jobs\PushLeadToPSP;
use App\User;
use Mockery\MockInterface;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(TenantedTestCase::class, MocksSnowflakes::class)
    ->group('SalesforcePositiveSalaryPackaging');

beforeEach(function () {
    test()->travelTo('2024-06-26 12:50:00');

    config([
        'bits.epoch' => test()->now(),
        'forrest.psp_credentials.default_owner_id' => '0052v00000C5Z3AAAV',
    ]);

    $this->withoutDefer();

    $this->pspHub = ReferralHub::factory()
        ->open()
        ->withLoanType(ReferralHubLoanType::NovatedLease)
        ->for(Group::factory()->psp()->withGroupAppManager()->create())
        ->create([
            'name' => 'Positive Salary Packaging',
        ]);

    $this->owner = $this->pspHub->group->groupAppManagers()->first();

    $this->withWorker(1)->withSequence(1)->mockSnowflakes();
});

describe(PushLeadToPSP::class, function () {
    it('does not push a lead if referral hub is still operating via LEVIN', function () {
        $this->mockPsp(function (MockInterface $mock) {
            $mock->shouldNotHaveBeenCalled();
        });

        $this->pspHub->update([
            'trigger_assister_submission' => true,
        ]);

        $introducer = User::factory()
            ->withDefaultGroup()
            ->create([
                'id' => '885043203943370752',
                'first_name' => 'Distinguished',
                'last_name' => 'Introducer',
                'phone' => '0411111112',
                'email' => 'distinguished.introducer@ultimo.finance',
            ]);

        $application = Application::factory()
            ->create([
                'id' => '885042140821524480',
                'owner_user_id' => $this->owner->id,
                'group_id' => $this->pspHub->group->id,
                'referred_by_id' => $introducer->id,
                'referred_to_id' => $this->pspHub->id,
            ]);

        Lead::factory()->withoutApplication()->create([
            'finance_for_business_purposes' => 'No',
            'person_1_email' => 'brucey.baby@shark.com',
            'person_1_first_name' => 'Bruce',
            'person_1_last_name' => 'Shark',
            'person_1_mobile' => '0400000000',
            'purchase_1_purchase_price' => 32000,
            'form' => Form::afxTickFlick()->value,
            'application_id' => $application->id,
        ]);

        assertDatabaseHas(Lead::class, [
            'nodifi_crm_reference' => null,
        ]);
    });

    it('does not push a lead if hub not using specific PSP crm', function () {
        $this->mockPsp(function (MockInterface $mock) {
            $mock->shouldNotHaveBeenCalled();
        });

        $this->pspHub->group->forceFill([
            'crm' => null,
        ]);
        $this->pspHub->group->save();

        $introducer = User::factory()
            ->withDefaultGroup()
            ->create([
                'id' => '885043203943370752',
                'first_name' => 'Distinguished',
                'last_name' => 'Introducer',
                'phone' => '0411111112',
                'email' => 'distinguished.introducer@ultimo.finance',
            ]);

        $application = Application::factory()
            ->create([
                'id' => '885042140821524480',
                'owner_user_id' => $this->owner->id,
                'group_id' => $this->pspHub->group->id,
                'referred_by_id' => $introducer->id,
                'referred_to_id' => $this->pspHub->id,
            ]);

        Lead::factory()->withoutApplication()->create([
            'finance_for_business_purposes' => 'No',
            'person_1_email' => 'brucey.baby@shark.com',
            'person_1_first_name' => 'Bruce',
            'person_1_last_name' => 'Shark',
            'person_1_mobile' => '0400000000',
            'purchase_1_purchase_price' => 32000,
            'form' => Form::afxTickFlick()->value,
            'application_id' => $application->id,
        ]);

        assertDatabaseHas(Lead::class, [
            'nodifi_crm_reference' => null,
        ]);
    });

    it('does not push a lead if not using new referral structure', function () {
        $this->mockPsp(function (MockInterface $mock) {
            $mock->shouldNotHaveBeenCalled();
        });

        $introducer = User::factory()
            ->withDefaultGroup()
            ->create([
                'id' => '885043203943370752',
                'first_name' => 'Distinguished',
                'last_name' => 'Introducer',
                'phone' => '0411111112',
                'email' => 'distinguished.introducer@ultimo.finance',
            ]);

        $application = Application::factory()
            ->create([
                'id' => '885042140821524480',
                'owner_user_id' => $this->owner->id,
                'group_id' => $this->pspHub->group->id,
            ]);

        Lead::factory()->withoutApplication()->create([
            'finance_for_business_purposes' => 'No',
            'person_1_email' => 'brucey.baby@shark.com',
            'person_1_first_name' => 'Bruce',
            'person_1_last_name' => 'Shark',
            'person_1_mobile' => '0400000000',
            'purchase_1_purchase_price' => 32000,
            'form' => Form::afxTickFlick()->value,
            'application_id' => $application->id,
        ]);

        assertDatabaseHas(Lead::class, [
            'nodifi_crm_reference' => null,
        ]);
    });

    it('throws an exception if the owner in config is not set', function () {
        config(['forrest.psp_credentials.default_owner_id' => null]);

        $this->mockPsp(function (MockInterface $mock) {
            $mock->shouldNotHaveBeenCalled();
        });

        $introducer = User::factory()
            ->withDefaultGroup()
            ->create([
                'id' => '885043203943370752',
                'first_name' => 'Distinguished',
                'last_name' => 'Introducer',
                'phone' => '0411111112',
                'email' => 'distinguished.introducer@ultimo.finance',
            ]);

        $application = Application::factory()
            ->create([
                'id' => '885042140821524480',
                'owner_user_id' => $this->owner->id,
                'group_id' => $this->pspHub->group->id,
                'referred_by_id' => $introducer->id,
                'referred_to_id' => $this->pspHub->id,
            ]);

        Lead::factory()->withoutApplication()->create([
            'finance_for_business_purposes' => 'No',
            'person_1_email' => 'brucey.baby@shark.com',
            'person_1_first_name' => 'Bruce',
            'person_1_last_name' => 'Shark',
            'person_1_mobile' => '0400000000',
            'purchase_1_purchase_price' => 32000,
            'form' => Form::afxTickFlick()->value,
            'application_id' => $application->id,
        ]);
    })->throws(RuntimeException::class, 'No default owner found in config');

    it('pushes a lead into salesforce', function () {
        $this->mockPsp(function (MockInterface $mock) {
            $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Account'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Account',
                            'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAG',
                        ],
                        'Id' => '0059200000B4ZbxAAG',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Contact'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Contact',
                            'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAC',
                        ],
                        'Id' => '0059200000B4ZbxAAC',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Conntact',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE AFXID__c = '12345'")->andReturn([
                'records' => [
                    'totalSize' => 0,
                    'done' => true,
                    'records' => [],
                ],
            ]);

            $mock->shouldReceive('sobjects')->with('Account', [
                'method' => 'POST',
                'body' => [
                    'Name' => 'Batman',
                    'Phone' => '0881233483',
                    'RecordTypeId' => '0059200000B4ZbxAAG',
                    'OwnerId' => '0052v00000C5Z3AAAV',
                    'BillingState' => AuState::VIC->value,
                    'BillingPostalCode' => null,
                    'AFXID__c' => '12345',
                ],
            ])->andReturn([
                'id' => 'account123',
                'success' => true,
            ]);

            $mock->shouldReceive('sobjects')->with('Contact/contact123', [
                'method' => 'PATCH',
                'body' => [
                    'AccountId' => 'account123',
                    'FirstName' => 'Distinguished',
                    'LastName' => 'Introducer',
                    'Email' => 'distinguished.introducer@ultimo.finance',
                    'MobilePhone' => '0411111112',
                    'AFXID__c' => '885043203943370752',
                    'RecordTypeId' => '0059200000B4ZbxAAC',
                ],
            ])->andReturn([
                'id' => 'contact123',
                'success' => true,
            ]);

            $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'PSP - Novated'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Lead',
                            'url' => '/services/data/v61.0/sobjects/Lead/0059200000B4ZbxAAF',
                        ],
                        'Id' => '0059200000B4ZbxAAF',
                        'Name' => 'PSP - Novated',
                        'SobjectType' => 'Lead',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id FROM Group WHERE Name = 'AFX - Leads'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Group',
                            'url' => '/services/data/v61.0/sobjects/Group/le-queue',
                        ],
                        'Id' => 'le-queue',
                        'Name' => 'AFX - Leads',
                        'SobjectType' => 'Group',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id FROM Contact WHERE AFXID__c = '885043203943370752'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Contact',
                            'url' => '/services/data/v61.0/sobjects/Contact/contact123',
                        ],
                        'Id' => 'contact123',
                        'Name' => 'Distinguished Introducer',
                        'SobjectType' => 'Contact',
                    ],
                ],
            ]);

            $mock->shouldReceive('sobjects')->with('Lead', [
                'method' => 'POST',
                'body' => [
                    'FirstName' => 'Bruce',
                    'LastName' => 'Shark',
                    'Email' => 'brucey.baby@shark.com',
                    'MobilePhone' => '0400000000',
                    'Phone' => null,
                    'Company' => 'Shark Inc.',
                    'LeadSource' => LeadSource::AssetFinanceExchange->value,
                    'RecordTypeId' => '0059200000B4ZbxAAF',
                    'Description' => 'Cool story bro',
                    'Nodifi_Application_GUID__c' => 'welpGUID',
                    'Introducer__c' => 'contact123',
                    'OwnerId' => 'le-queue',
                    'State' => AuState::VIC->value,
                ],
            ])->andReturn([
                'id' => 'i-like-to-move-it-move-it',
                'success' => true,
            ]);
        });

        $introducer = User::factory()
            ->withDefaultGroup([
                'id' => '12345',
                'name' => 'Batman',
                'phone' => '0881233483',
                'state' => AuState::VIC->value,
            ])
            ->create([
                'id' => '885043203943370752',
                'first_name' => 'Distinguished',
                'last_name' => 'Introducer',
                'phone' => '0411111112',
                'email' => 'distinguished.introducer@ultimo.finance',
            ]);

        $application = Application::factory()
            ->create([
                'id' => '885042140821524480',
                'guid' => 'welpGUID',
                'owner_user_id' => $this->owner->id,
                'group_id' => $this->pspHub->group->id,
                'referred_by_id' => $introducer->id,
                'referred_to_id' => $this->pspHub->id,
            ]);

        Lead::factory()->withoutApplication()->create([
            'finance_for_business_purposes' => 'No',
            'person_1_email' => 'brucey.baby@shark.com',
            'person_1_first_name' => 'Bruce',
            'person_1_last_name' => 'Shark',
            'person_1_mobile' => '0400000000',
            'employer_name' => 'Shark Inc.',
            'notes' => 'Cool story bro',
            'purchase_1_purchase_price' => 32000,
            'form' => Form::afxTickFlick()->value,
            'application_id' => $application->id,
        ]);

        assertDatabaseHas(Lead::class, [
            'nodifi_crm_reference' => 'i-like-to-move-it-move-it',
        ]);
    });

    it('pushes a lead with an existing introducer user from SF', function () {
        $this->mockPsp(function (MockInterface $mock) {
            $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Account'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Account',
                            'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAG',
                        ],
                        'Id' => '0059200000B4ZbxAAG',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Contact'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Contact',
                            'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAC',
                        ],
                        'Id' => '0059200000B4ZbxAAC',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Conntact',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE AFXID__c = '12345'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Account',
                            'url' => '/services/data/v61.0/sobjects/Contact/account123',
                        ],
                        'Id' => 'account123',
                        'Name' => 'Batman',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id FROM Contact WHERE AFXID__c = '885043203943370752'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Contact',
                            'url' => '/services/data/v61.0/sobjects/Contact/contact123',
                        ],
                        'Id' => 'contact123',
                        'Name' => 'Distinguished Introducer',
                        'SobjectType' => 'Contact',
                    ],
                ],
            ]);

            $mock->shouldReceive('sobjects')->with('Account/account123', [
                'method' => 'PATCH',
                'body' => [
                    'Name' => 'Batman',
                    'Phone' => '0881233483',
                    'RecordTypeId' => '0059200000B4ZbxAAG',
                    'BillingState' => AuState::VIC->value,
                    'BillingPostalCode' => null,
                    'AFXID__c' => '12345',
                ],
            ])->andReturn([
                'id' => 'account123',
                'success' => true,
            ]);

            $mock->shouldReceive('sobjects')->with('Contact/contact123', [
                'method' => 'PATCH',
                'body' => [
                    'AccountId' => 'account123',
                    'FirstName' => 'Existing',
                    'LastName' => 'Introducer',
                    'Email' => 'existing.introducer@ultimo.finance',
                    'MobilePhone' => '0411111112',
                    'AFXID__c' => '885043203943370752',
                    'RecordTypeId' => '0059200000B4ZbxAAC',
                ],
            ])->andReturn([
                'id' => 'contact123',
                'success' => true,
            ]);

            $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'PSP - Novated'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Lead',
                            'url' => '/services/data/v61.0/sobjects/Lead/0059200000B4ZbxAAF',
                        ],
                        'Id' => '0059200000B4ZbxAAF',
                        'Name' => 'PSP - Novated',
                        'SobjectType' => 'Lead',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id FROM Group WHERE Name = 'AFX - Leads'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Group',
                            'url' => '/services/data/v61.0/sobjects/Group/le-queue',
                        ],
                        'Id' => 'le-queue',
                        'Name' => 'AFX - Leads',
                        'SobjectType' => 'Group',
                    ],
                ],
            ]);

            $mock->shouldReceive('sobjects')->with('Lead', [
                'method' => 'POST',
                'body' => [
                    'FirstName' => 'Bruce',
                    'LastName' => 'Shark',
                    'Email' => 'brucey.baby@shark.com',
                    'MobilePhone' => '0400000000',
                    'Phone' => null,
                    'Company' => 'Shark Inc.',
                    'LeadSource' => LeadSource::AssetFinanceExchange->value,
                    'RecordTypeId' => '0059200000B4ZbxAAF',
                    'Description' => 'Cool story bro',
                    'Nodifi_Application_GUID__c' => 'welpGUID',
                    'Introducer__c' => 'contact123',
                    'OwnerId' => 'le-queue',
                    'State' => AuState::VIC->value,
                ],
            ])->andReturn([
                'id' => 'i-like-to-move-it-move-it',
                'success' => true,
            ]);
        });

        $introducer = User::factory()
            ->withDefaultGroup([
                'id' => '12345',
                'name' => 'Batman',
                'phone' => '0881233483',
                'state' => AuState::VIC->value,
            ])
            ->create([
                'id' => '885043203943370752',
                'first_name' => 'Existing',
                'last_name' => 'Introducer',
                'phone' => '0411111112',
                'email' => 'existing.introducer@ultimo.finance',
            ]);

        $application = Application::factory()
            ->create([
                'id' => '885042140821524480',
                'guid' => 'welpGUID',
                'owner_user_id' => $this->owner->id,
                'group_id' => $this->pspHub->group->id,
                'referred_by_id' => $introducer->id,
                'referred_to_id' => $this->pspHub->id,
            ]);

        Lead::factory()->withoutApplication()->create([
            'finance_for_business_purposes' => 'No',
            'person_1_email' => 'brucey.baby@shark.com',
            'person_1_first_name' => 'Bruce',
            'person_1_last_name' => 'Shark',
            'person_1_mobile' => '0400000000',
            'employer_name' => 'Shark Inc.',
            'notes' => 'Cool story bro',
            'purchase_1_purchase_price' => 32000,
            'form' => Form::afxTickFlick()->value,
            'application_id' => $application->id,
        ]);

        assertDatabaseHas(Lead::class, [
            'nodifi_crm_reference' => 'i-like-to-move-it-move-it',
        ]);
    });

    it('pushes a lead with an existing introducer when form source is MyCRM', function () {
        $this->mockPsp(function (MockInterface $mock) {
            $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Account'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Account',
                            'url' => '/services/data/v61.0/sobjects/Account/0059200000B4ZbxAAG',
                        ],
                        'Id' => '0059200000B4ZbxAAG',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'Assister - Referrer' AND sObjectType = 'Contact'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Contact',
                            'url' => '/services/data/v61.0/sobjects/Contact/0059200000B4ZbxAAC',
                        ],
                        'Id' => '0059200000B4ZbxAAC',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Conntact',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id FROM Account WHERE AFXID__c = '12345'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Account',
                            'url' => '/services/data/v61.0/sobjects/Contact/account123',
                        ],
                        'Id' => 'account123',
                        'Name' => 'Batman',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id FROM Contact WHERE AFXID__c = '885043203943370752'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Contact',
                            'url' => '/services/data/v61.0/sobjects/Contact/contact123',
                        ],
                        'Id' => 'contact123',
                        'Name' => 'Distinguished Introducer',
                        'SobjectType' => 'Contact',
                    ],
                ],
            ]);

            $mock->shouldReceive('sobjects')->with('Account/account123', [
                'method' => 'PATCH',
                'body' => [
                    'Name' => 'Batman',
                    'Phone' => '0881233483',
                    'RecordTypeId' => '0059200000B4ZbxAAG',
                    'BillingState' => AuState::VIC->value,
                    'BillingPostalCode' => null,
                    'AFXID__c' => '12345',
                ],
            ])->andReturn([
                'id' => 'account123',
                'success' => true,
            ]);

            $mock->shouldReceive('sobjects')->with('Contact/contact123', [
                'method' => 'PATCH',
                'body' => [
                    'AccountId' => 'account123',
                    'FirstName' => 'Existing',
                    'LastName' => 'Introducer',
                    'Email' => 'existing.introducer@ultimo.finance',
                    'MobilePhone' => '0411111112',
                    'AFXID__c' => '885043203943370752',
                    'RecordTypeId' => '0059200000B4ZbxAAC',
                ],
            ])->andReturn([
                'id' => 'contact123',
                'success' => true,
            ]);

            $mock->shouldReceive('query')->with("SELECT Id, Name, sObjectType FROM RecordType WHERE Name = 'PSP - Novated'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Lead',
                            'url' => '/services/data/v61.0/sobjects/Lead/0059200000B4ZbxAAF',
                        ],
                        'Id' => '0059200000B4ZbxAAF',
                        'Name' => 'PSP - Novated',
                        'SobjectType' => 'Lead',
                    ],
                ],
            ]);

            $mock->shouldReceive('query')->with("SELECT Id FROM Group WHERE Name = 'AFX - Leads'")->andReturn([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Group',
                            'url' => '/services/data/v61.0/sobjects/Group/le-queue',
                        ],
                        'Id' => 'le-queue',
                        'Name' => 'AFX - Leads',
                        'SobjectType' => 'Group',
                    ],
                ],
            ]);

            $mock->shouldReceive('sobjects')->with('Lead', [
                'method' => 'POST',
                'body' => [
                    'FirstName' => 'Bruce',
                    'LastName' => 'Shark',
                    'Email' => 'brucey.baby@shark.com',
                    'MobilePhone' => '0400000000',
                    'Phone' => null,
                    'Company' => 'Shark Inc.',
                    'LeadSource' => LeadSource::AssetFinanceExchange->value,
                    'RecordTypeId' => '0059200000B4ZbxAAF',
                    'Description' => 'Cool story bro',
                    'Nodifi_Application_GUID__c' => 'welpGUID',
                    'Introducer__c' => 'contact123',
                    'OwnerId' => 'le-queue',
                    'State' => AuState::VIC->value,
                ],
            ])->andReturn([
                'id' => 'i-like-to-move-it-move-it',
                'success' => true,
            ]);
        });

        $introducer = User::factory()
            ->withDefaultGroup([
                'id' => '12345',
                'name' => 'Batman',
                'phone' => '0881233483',
                'state' => AuState::VIC->value,
            ])
            ->create([
                'id' => '885043203943370752',
                'first_name' => 'Existing',
                'last_name' => 'Introducer',
                'phone' => '0411111112',
                'email' => 'existing.introducer@ultimo.finance',
            ]);

        $application = Application::factory()
            ->create([
                'id' => '885042140821524480',
                'guid' => 'welpGUID',
                'owner_user_id' => $this->owner->id,
                'group_id' => $this->pspHub->group->id,
                'referred_by_id' => $introducer->id,
                'referred_to_id' => $this->pspHub->id,
            ]);

        Lead::factory()->withoutApplication()->create([
            'finance_for_business_purposes' => 'No',
            'person_1_email' => 'brucey.baby@shark.com',
            'person_1_first_name' => 'Bruce',
            'person_1_last_name' => 'Shark',
            'person_1_mobile' => '0400000000',
            'employer_name' => 'Shark Inc.',
            'notes' => 'Cool story bro',
            'purchase_1_purchase_price' => 32000,
            'form' => Form::myCrmTickFlick()->value,
            'application_id' => $application->id,
        ]);

        assertDatabaseHas(Lead::class, [
            'nodifi_crm_reference' => 'i-like-to-move-it-move-it',
        ]);
    });
});
