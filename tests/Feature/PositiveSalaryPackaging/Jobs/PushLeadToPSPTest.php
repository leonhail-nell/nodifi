<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\Form;
use App\PositiveSalaryPackaging\Jobs\PushLeadToPSP;
use App\User;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(TenantedTestCase::class, MocksSnowflakes::class)
    ->group('SalesforcePositiveSalaryPackaging');

beforeEach(function () {
    test()->travelTo('2024-06-26 12:50:00');

    config([
        'bits.epoch' => test()->now(),
        'services.salesforce.instances.psp.default_owner_id' => '0052v00000C5Z3AAAV',
        'services.salesforce.instances.psp.username' => 'test@example.com',
        'services.salesforce.instances.psp.password' => 'test_password',
        'services.salesforce.instances.psp.client_id' => 'test_client_id',
        'services.salesforce.instances.psp.client_secret' => 'test_client_secret',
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
    it('does not push a lead if hub not using specific PSP crm', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_access_token',
                'instance_url' => 'https://test.salesforce.com',
            ]),
        ]);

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
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_access_token',
                'instance_url' => 'https://test.salesforce.com',
            ]),
        ]);

        User::factory()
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
        config(['services.salesforce.instances.psp.default_owner_id' => null]);

        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_access_token',
                'instance_url' => 'https://test.salesforce.com',
            ]),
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
    })->throws(RuntimeException::class, 'No default owner found in config');

    it('pushes a lead into salesforce', function () {
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_access_token',
                'instance_url' => 'https://test.salesforce.com',
            ]),
            // SyncIntroducer queries for Account RecordType
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAG',
                        ],
                        'Id' => '0059200000B4ZbxAAG',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]),
            // SyncIntroducer queries for Contact RecordType
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAC',
                        ],
                        'Id' => '0059200000B4ZbxAAC',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Contact',
                    ],
                ],
            ]),
            // SyncIntroducer checks if Account exists
            MockResponse::make([
                'totalSize' => 0,
                'done' => true,
                'records' => [],
            ]),
            // SyncIntroducer checks if Contact exists
            MockResponse::make([
                'totalSize' => 0,
                'done' => true,
                'records' => [],
            ]),
            // SyncIntroducer creates Account
            MockResponse::make([
                'id' => 'account123',
                'success' => true,
            ]),
            // SyncIntroducer creates Contact
            MockResponse::make([
                'id' => 'contact123',
                'success' => true,
            ]),
            // PushLeadToPSP queries for PSP record types
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAF',
                        ],
                        'Id' => '0059200000B4ZbxAAF',
                        'Name' => 'PSP - Novated',
                        'SobjectType' => 'Lead',
                    ],
                ],
            ]),
            // PushLeadToPSP queries for AFX Leads queue
            MockResponse::make([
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
            ]),
            // PushLeadToPSP queries for the introducer contact
            MockResponse::make([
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
            ]),
            // PushLeadToPSP creates the Lead
            MockResponse::make([
                'id' => 'i-like-to-move-it-move-it',
                'success' => true,
            ]),
        ]);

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
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_access_token',
                'instance_url' => 'https://test.salesforce.com',
            ]),
            // SyncIntroducer queries for Account RecordType
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAG',
                        ],
                        'Id' => '0059200000B4ZbxAAG',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]),
            // SyncIntroducer queries for Contact RecordType
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAC',
                        ],
                        'Id' => '0059200000B4ZbxAAC',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Contact',
                    ],
                ],
            ]),
            // SyncIntroducer checks if Account exists (finds existing)
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Account',
                            'url' => '/services/data/v61.0/sobjects/Account/account123',
                        ],
                        'Id' => 'account123',
                        'Name' => 'Batman',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]),
            // SyncIntroducer checks if Contact exists (finds existing)
            MockResponse::make([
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
            ]),
            // SyncIntroducer updates existing Account
            MockResponse::make([
                'success' => true,
            ]),
            // SyncIntroducer updates existing Contact
            MockResponse::make([
                'success' => true,
            ]),
            // PushLeadToPSP queries for the introducer contact
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Contact',
                            'url' => '/services/data/v61.0/sobjects/Contact/contact123',
                        ],
                        'Id' => 'contact123',
                        'Name' => 'Existing Introducer',
                        'SobjectType' => 'Contact',
                    ],
                ],
            ]),
            // PushLeadToPSP queries for PSP record types
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAF',
                        ],
                        'Id' => '0059200000B4ZbxAAF',
                        'Name' => 'PSP - Novated',
                        'SobjectType' => 'Lead',
                    ],
                ],
            ]),
            // PushLeadToPSP queries for AFX Leads queue
            MockResponse::make([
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
            ]),
            // PushLeadToPSP creates the Lead
            MockResponse::make([
                'id' => 'i-like-to-move-it-move-it',
                'success' => true,
            ]),
        ]);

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
        Saloon::fake([
            LoginApiUser::class => MockResponse::make([
                'access_token' => 'fake_access_token',
                'instance_url' => 'https://test.salesforce.com',
            ]),
            // SyncIntroducer queries for Account RecordType
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAG',
                        ],
                        'Id' => '0059200000B4ZbxAAG',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]),
            // SyncIntroducer queries for Contact RecordType
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'RecordType',
                            'url' => '/services/data/v61.0/sobjects/RecordType/0059200000B4ZbxAAC',
                        ],
                        'Id' => '0059200000B4ZbxAAC',
                        'Name' => 'Assister - Referrer',
                        'SobjectType' => 'Contact',
                    ],
                ],
            ]),
            // SyncIntroducer checks if Account exists (finds existing)
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Account',
                            'url' => '/services/data/v61.0/sobjects/Account/account123',
                        ],
                        'Id' => 'account123',
                        'Name' => 'Batman',
                        'SobjectType' => 'Account',
                    ],
                ],
            ]),
            // SyncIntroducer checks if Contact exists (finds existing)
            MockResponse::make([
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
            ]),
            // SyncIntroducer updates existing Account
            MockResponse::make([
                'success' => true,
            ]),
            // SyncIntroducer updates existing Contact
            MockResponse::make([
                'success' => true,
            ]),
            // PushLeadToPSP queries for the introducer contact
            MockResponse::make([
                'totalSize' => 1,
                'done' => true,
                'records' => [
                    [
                        'attributes' => [
                            'type' => 'Contact',
                            'url' => '/services/data/v61.0/sobjects/Contact/contact123',
                        ],
                        'Id' => 'contact123',
                        'Name' => 'Existing Introducer',
                        'SobjectType' => 'Contact',
                    ],
                ],
            ]),
            // PushLeadToPSP queries for PSP record types
            MockResponse::make([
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
            ]),
            // PushLeadToPSP queries for AFX Leads queue
            MockResponse::make([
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
            ]),
            // PushLeadToPSP creates the Lead
            MockResponse::make([
                'id' => 'i-like-to-move-it-move-it',
                'success' => true,
            ]),
        ]);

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
