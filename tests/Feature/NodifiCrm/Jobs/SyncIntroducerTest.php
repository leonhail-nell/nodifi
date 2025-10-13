<?php

declare(strict_types=1);

use App\Data\Groups\GroupSettingsData;
use App\Enums\AuState;
use App\Models\Application\Group;
use App\NodifiCRM\Jobs\SyncIntroducer;
use App\User;
use Mockery\MockInterface;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class, MocksForrest::class)
    ->group('SalesforceNodifiCrm');

describe(SyncIntroducer::class, function () {
    it('does not sync an introducer if the they do not have a default group', function () {
        withoutExceptionHandling();

        $this->mockForrest(function (MockInterface $mock) {
            $mock->shouldNotHaveBeenCalled();
        });

        $groupLessUser = User::factory()
            ->active()
            ->create();

        SyncIntroducer::dispatchSync($groupLessUser, User::factory()->active()->withDefaultGroup()->create());
    })->throws(RuntimeException::class, 'No default group found for introducer');

    it('will update an introducer account with their co-pilot processing flag correctly', function (bool $usesCoPilotProcessing) {
        withoutExceptionHandling();

        $this->mockForrest(function (MockInterface $mock) use ($usesCoPilotProcessing) {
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

            $mock->shouldReceive('query')->with("SELECT Id FROM Contact WHERE NodifiID__c = '1077825264060469248' AND OwnerId = '0059200000B4ZbxAAF'")->andReturn([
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
                    'CoPilot_Processing__c' => $usesCoPilotProcessing,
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
                    'Email' => 'distinguished.introducer@ultimo.finance',
                    'OtherState' => AuState::NSW->value,
                    'AccountId' => '0059200000B4ZbxAAG',
                    'IsIntroducer__c' => true,
                    'NodifiID__c' => '1077825264060469248',
                    'MobilePhone' => '0411111112',
                ],
            ])->andReturn([
                'success' => true,
                'id' => '0059200000B4ZbxAAG',
            ]);
        });

        $group = Group::factory()->nodifiCrm()->create([
            'id' => '885043016017580032',
            'name' => 'Default Group',
            'state' => AuState::VIC->value,
            'settings' => GroupSettingsData::fromArray([
                'usesCoPilotProcessing' => $usesCoPilotProcessing,
            ])->toArray(),
        ]);

        $owner = User::factory()
            ->withDefaultGroup()
            ->groupAppManager()
            ->create([
                'id' => '885043203943370752',
                'first_name' => 'Old',
                'last_name' => 'Mate',
                'email' => 'old@mate.executor',
                'default_group_id' => $group->id,
            ]);

        $introducer = User::factory()
            ->hasAttached($group)
            ->create([
                'id' => '1077825264060469248',
                'first_name' => 'Distinguished',
                'last_name' => 'Introducer',
                'email' => 'distinguished.introducer@ultimo.finance',
                'phone' => '0411111112',
                'default_group_id' => $group->id,
                'state' => AuState::NSW->value,
            ]);

        SyncIntroducer::dispatchSync($introducer, $owner);
    })->with([
        'Introducer Group has CoPilot Processing' => true,
        'Introducer Group does not have CoPilot Processing' => false,
    ]);
});
