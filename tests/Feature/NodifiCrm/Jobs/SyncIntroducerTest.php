<?php

declare(strict_types=1);

use App\Data\Groups\GroupSettingsData;
use App\Enums\AuState;
use App\Models\Application\Group;
use App\NodifiCRM\Jobs\SyncIntroducer;
use App\User;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\SalesforceFixture;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('SalesforceNodifiCrm');

describe(SyncIntroducer::class, function () {
    it('does not sync an introducer if the they do not have a default group', function () {
        withoutExceptionHandling();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
        ]);

        $groupLessUser = User::factory()
            ->active()
            ->create();

        SyncIntroducer::dispatchSync($groupLessUser, User::factory()->active()->withDefaultGroup()->create());
    })->throws(RuntimeException::class, 'No default group found for introducer');

    it('will update an introducer account with their co-pilot processing flag correctly', function (bool $usesCoPilotProcessing) {
        withoutExceptionHandling();

        Saloon::fake([
            LoginApiUser::class => new SalesforceFixture('salesforce/user/auth'),
            // First query: FindUserByEmailAction
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'User',
                            'url' => '/services/data/v61.0/sobjects/User/0059200000B4ZbxAAF',
                        ],
                        'Id' => '0059200000B4ZbxAAF',
                        'Email' => 'old@mate.executor',
                        'FirstName' => 'Old',
                        'LastName' => 'Mate',
                        'IsActive' => true,
                        'UserRole' => ['Name' => 'System Administrator'],
                    ],
                ],
            ]),
            // Second query: GetRecordTypesAction
            MockResponse::make([
                'totalSize' => 2,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/contact-record-type-id',
                        ],
                        'Id' => 'contact-record-type-id',
                        'Name' => 'Contact',
                        'DeveloperName' => 'Contact',
                        'SobjectType' => 'Contact',
                        'IsActive' => true,
                    ],
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/organisation-record-type-id',
                        ],
                        'Id' => 'organisation-record-type-id',
                        'Name' => 'Organisation',
                        'DeveloperName' => 'Organisation',
                        'SobjectType' => 'Account',
                        'IsActive' => true,
                    ],
                ],
            ]),
            // Third query: FindAccountAction - no existing account found
            MockResponse::make([
                'totalSize' => 0,
                'done' => true,
                'records' => [],
            ]),
            // Fourth query: FindContactAction - no existing contact found
            MockResponse::make([
                'totalSize' => 0,
                'done' => true,
                'records' => [],
            ]),
            // CreateAccountAction response
            MockResponse::make(['success' => true, 'id' => 'new-account-id']),
            // CreateContactAction response
            MockResponse::make(['success' => true, 'id' => 'new-contact-id']),
        ]);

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
            ->groupAppManager()->active()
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

        // Verify that the expected Salesforce API calls were made
        Saloon::assertSentCount(7); // Auth + FindUser + GetRecordTypes + FindAccount + FindContact + CreateAccount + CreateContact
    })->with([
        'Introducer Group has CoPilot Processing' => true,
        'Introducer Group does not have CoPilot Processing' => false,
    ]);
});
