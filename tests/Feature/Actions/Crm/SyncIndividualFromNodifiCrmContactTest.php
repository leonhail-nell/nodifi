<?php

declare(strict_types=1);

use App\Actions\Crm\SyncIndividualFromNodifiCrmContact;
use App\Crm\Data\IntroducerData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Enums\Crm;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use App\Salesforce\Data\CampaignData;
use App\Salesforce\Data\ContactData;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseEmpty;

uses(TenantedTestCase::class);

it('creates a new individual when none exists with external id', function () {
    $brokerGroup = Group::factory()
        ->nodifiCrm()
        ->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_123',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'john.smith@example.test',
        phone: '0412345678',
        mobilePhone: '0412345678',
        firstName: 'John',
        middleName: 'King',
        lastName: 'Smith',
        birthdate: Date::parse('1990-05-15'),
        title: 'Mr',
        campaigns: [],
    );

    expect(app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact))
        ->toBeInstanceOf(Individual::class)
        ->external_id->toBe('SF_CONTACT_123')
        ->owning_user_id->toBe($owner->id)
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->first_name->toBe('John')
        ->middle_name->toBe('King')
        ->last_name->toBe('Smith')
        ->email->toBe('john.smith@example.test')
        ->phone->value()->toBe('0412345678')
        ->date_of_birth->toDateString()->toBe('1990-05-15');

    // Verify it was created in the database
    expect(Individual::where('external_id', 'SF_CONTACT_123')->count())->toBe(1);
});

it('updates existing individual when one exists with external id', function () {
    $brokerGroup = Group::factory()
        ->nodifiCrm()
        ->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    // Create an existing individual with external_id
    $existing = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->withExternalId('SF_CONTACT_123')
        ->create([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane.doe@example.test',
        ]);

    $contact = new ContactData(
        id: 'SF_CONTACT_123',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'john.smith@example.test',
        phone: '0412345678',
        mobilePhone: '0412345678',
        firstName: 'John',
        middleName: 'King',
        lastName: 'Smith',
        birthdate: Date::parse('1990-05-15'),
        title: 'Mr',
        campaigns: [],
    );

    expect(app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact))
        ->toBeInstanceOf(Individual::class)
        ->id->toBe($existing->id)
        ->external_id->toBe('SF_CONTACT_123')
        ->first_name->toBe('John') // Changesd
        ->middle_name->toBe('King')
        ->last_name->toBe('Smith') // Changesd
        ->email->toBe('john.smith@example.test') // Changesd
        ->date_of_birth->toDateString()->toBe('1990-05-15');

    // Verify only one individual exists with this external_id
    expect(Individual::where('external_id', 'SF_CONTACT_123')->count())->toBe(1);
});

it('handles ContactData with null/missing fields gracefully', function () {
    $brokerGroup = Group::factory()
        ->nodifiCrm()
        ->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_MINIMAL',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: null,
        email: null,
        phone: null,
        mobilePhone: null,
        firstName: 'John',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    expect(app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact))
        ->toBeInstanceOf(Individual::class)
        ->external_id->toBe('SF_CONTACT_MINIMAL')
        ->first_name->toBe('John')
        ->middle_name->toBeNull()
        ->last_name->toBe('Smith')
        ->email->toBeNull()
        ->phone->toBeNull()
        ->date_of_birth->toBeNull();
});

it('enforces broker group scoping for external id uniqueness', function () {
    $brokerGroup1 = Group::factory()->nodifiCrm()->create();
    $brokerGroup2 = Group::factory()->nodifiCrm()->create();

    $owner1 = User::factory()
        ->active()
        ->for($brokerGroup1, 'defaultGroup')
        ->hasAttached($brokerGroup1)
        ->create();

    $owner2 = User::factory()
        ->active()
        ->for($brokerGroup2, 'defaultGroup')
        ->hasAttached($brokerGroup2)
        ->create();

    // Create individual in broker group 1 with external_id
    $contact1 = new ContactData(
        id: 'SF_CONTACT_SHARED',
        brokerGroupId: (int) $brokerGroup1->id,
        brokerGroupName: 'Broker Group 1',
        ownerId: (int) $owner1->id,
        mycrmId: 456,
        email: 'john@group1.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'John',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    $individual1 = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact1);

    // Create individual in broker group 2 with SAME external_id
    $contact2 = new ContactData(
        id: 'SF_CONTACT_SHARED',
        brokerGroupId: (int) $brokerGroup2->id,
        brokerGroupName: 'Broker Group 2',
        ownerId: (int) $owner2->id,
        mycrmId: 789,
        email: 'jane@group2.test',
        phone: '0498765432',
        mobilePhone: null,
        firstName: 'Jane',
        middleName: null,
        lastName: 'Doe',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    $individual2 = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact2);

    // Verify they are different individuals
    expect($individual1)
        ->id->not->toBe($individual2->id)
        ->external_id->toBe('SF_CONTACT_SHARED')
        ->owning_broker_group_id->toBe($brokerGroup1->id);

    expect($individual2)
        ->id->not->toBe($individual1->id)
        ->external_id->toBe('SF_CONTACT_SHARED')
        ->owning_broker_group_id->toBe($brokerGroup2->id);

    // Verify two individuals exist with the same external_id across different broker groups
    expect(Individual::where('external_id', 'SF_CONTACT_SHARED')->count())->toBe(2);
});

it('prefers mobile phone over phone when both are provided', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_MOBILE',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'john@example.test',
        phone: '0212345678',
        mobilePhone: '0412345678',
        firstName: 'John',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual)->phone->value()->toBe('0412345678');
});

it('uses phone when mobile phone is not provided', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_PHONE',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'john@example.test',
        phone: '0212345678',
        mobilePhone: null,
        firstName: 'John',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual)->phone->value()->toBe('0212345678');
});

it('only syncs individuals for nodificrm groups', function () {
    $nodifiCrmGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($nodifiCrmGroup, 'defaultGroup')
        ->hasAttached($nodifiCrmGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_NODIFICRM',
        brokerGroupId: (int) $nodifiCrmGroup->id,
        brokerGroupName: 'NodifiCRM Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'nodificrm@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'NodifiCRM',
        middleName: null,
        lastName: 'Contact',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual)
        ->not->toBeNull()
        ->external_id->toBe('SF_CONTACT_NODIFICRM');

    // Verify it was created
    expect(Individual::where('external_id', 'SF_CONTACT_NODIFICRM')->count())->toBe(1);
});

it('does not sync individuals for groups not using nodificrm', function (Crm $crm) {
    $newCrmGroup = Group::factory()->create([
        'crm' => $crm,
    ]);

    $contact = new ContactData(
        id: 'SF_CONTACT_UNSUPPORTED_CRM',
        brokerGroupId: (int) $newCrmGroup->id,
        brokerGroupName: "{$crm->value} Group",
        ownerId: 1,
        mycrmId: 456,
        email: 'unsupported@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'NewCRM',
        middleName: null,
        lastName: 'Contact',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    expect(app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact))->toBeNull();

    // Verify no Individual was created
    assertDatabaseEmpty('individuals');
})->with([
    'NewCRM' => [Crm::NewCRM],
    'MyCRM' => [Crm::MyCRM],
    'PSP' => [Crm::PSP],
]);

it('does not create individual when owner user cannot be found in broker group', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_NO_OWNER',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: 999999,
        mycrmId: 456,
        email: 'noowner@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'No',
        middleName: null,
        lastName: 'Owner',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    expect(app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact))->toBeNull();

    assertDatabaseEmpty('individuals');
});

it('syncs marketing tags from campaigns when creating individual', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_CAMPAIGNS',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'campaigns@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Campaign',
        middleName: null,
        lastName: 'Test',
        birthdate: null,
        title: null,
        campaigns: [
            new CampaignData('VIP Customer'),
            new CampaignData('Newsletter Subscriber'),
            new CampaignData('Event Attendee'),
        ],
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual->marketingTags)->toHaveCount(3);
    expect($individual->marketingTags->pluck('name')->toArray())
        ->toContain('VIP Customer')
        ->toContain('Newsletter Subscriber')
        ->toContain('Event Attendee');
});

it('syncs marketing tags from campaigns when updating individual', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    // Create individual with existing tags
    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->withExternalId('SF_CONTACT_UPDATE_CAMPAIGNS')
        ->create();

    $existingTag = MarketingTag::factory()->create([
        'owning_broker_group_id' => $brokerGroup->id,
        'name' => 'Old Tag',
    ]);

    $individual->marketingTags()->attach($existingTag->id);
    expect($individual->refresh()->marketingTags)->toHaveCount(1);

    $contact = new ContactData(
        id: 'SF_CONTACT_UPDATE_CAMPAIGNS',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'update@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Update',
        middleName: null,
        lastName: 'Test',
        birthdate: null,
        title: null,
        campaigns: [
            new CampaignData('New Campaign 1'),
            new CampaignData('New Campaign 2'),
        ],
    );

    $updatedIndividual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    // Old tag should be removed, new campaign tags should be present
    expect($updatedIndividual->marketingTags)->toHaveCount(2);
    expect($updatedIndividual->marketingTags->pluck('name')->toArray())
        ->toContain('New Campaign 1')
        ->toContain('New Campaign 2')
        ->not->toContain('Old Tag');
});

it('removes all marketing tags when campaigns array is empty', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->withExternalId('SF_CONTACT_NO_CAMPAIGNS')
        ->create();

    $existingTag = MarketingTag::factory()->create([
        'owning_broker_group_id' => $brokerGroup->id,
        'name' => 'Existing Tag',
    ]);

    $individual->marketingTags()->attach($existingTag->id);
    expect($individual->refresh()->marketingTags)->toHaveCount(1);

    $contact = new ContactData(
        id: 'SF_CONTACT_NO_CAMPAIGNS',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'nocampaigns@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'No',
        middleName: null,
        lastName: 'Campaigns',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    $updatedIndividual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($updatedIndividual->marketingTags)->toHaveCount(0);
});

it('deduplicates campaign tags with same name', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_DUPLICATE_CAMPAIGNS',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'duplicate@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Duplicate',
        middleName: null,
        lastName: 'Test',
        birthdate: null,
        title: null,
        campaigns: [
            new \App\Salesforce\Data\CampaignData('VIP Customer'),
            new \App\Salesforce\Data\CampaignData('VIP Customer'),
            new \App\Salesforce\Data\CampaignData('Newsletter'),
        ],
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    // Should only have 2 tags, not 3
    expect($individual->marketingTags)->toHaveCount(2);
    expect($individual->marketingTags->pluck('name')->toArray())
        ->toContain('VIP Customer')
        ->toContain('Newsletter');
});

it('syncs marketing consent as inverse of optedOutOfEmail when creating', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    // Test optedOutOfEmail = false → marketing_consent = true
    $contact = new ContactData(
        id: 'SF_CONTACT_CONSENT_TRUE',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'consent@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Consent',
        middleName: null,
        lastName: 'Test',
        birthdate: null,
        title: null,
        campaigns: [],
        optedOutOfEmail: false,
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual->marketing_consent)->toBeTrue();
});

it('syncs marketing consent as inverse of optedOutOfEmail when updating', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->withExternalId('SF_CONTACT_CONSENT_UPDATE')
        ->create([
            'marketing_consent' => true,
        ]);

    // Test optedOutOfEmail = true → marketing_consent = false
    $contact = new ContactData(
        id: 'SF_CONTACT_CONSENT_UPDATE',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'optout@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Opt',
        middleName: null,
        lastName: 'Out',
        birthdate: null,
        title: null,
        campaigns: [],
        optedOutOfEmail: true,
    );

    $updatedIndividual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($updatedIndividual->marketing_consent)->toBeFalse();
});

it('creates marketing tags scoped to correct broker group', function () {
    $brokerGroup1 = Group::factory()->nodifiCrm()->create();
    $brokerGroup2 = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup1, 'defaultGroup')
        ->hasAttached($brokerGroup1)
        ->create();

    // Create tag with same name in different group
    MarketingTag::factory()->create([
        'owning_broker_group_id' => $brokerGroup2->id,
        'name' => 'VIP Customer',
    ]);

    $contact = new ContactData(
        id: 'SF_CONTACT_SCOPED_TAGS',
        brokerGroupId: (int) $brokerGroup1->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'scoped@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Scoped',
        middleName: null,
        lastName: 'Test',
        birthdate: null,
        title: null,
        campaigns: [
            new \App\Salesforce\Data\CampaignData('VIP Customer'),
        ],
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual->marketingTags)->toHaveCount(1);
    expect($individual->marketingTags->first())
        ->owning_broker_group_id->toBe($brokerGroup1->id)
        ->name->toBe('VIP Customer');

    // Should have created a new tag for group1
    expect(MarketingTag::where('name', 'VIP Customer')->count())->toBe(2);
});

it('creates individual with sole trader flag when provided', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_SOLE_TRADER',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'soletrader@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'John',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
        optedOutOfEmail: false,
        isSoleTrader: true,
        businessName: 'Smith Enterprises',
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual)
        ->is_sole_trader->toBeTrue()
        ->business_name->toBe('Smith Enterprises');
});

it('updates individual with sole trader information', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $existing = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->withExternalId('SF_CONTACT_UPDATE_SOLE_TRADER')
        ->create([
            'is_sole_trader' => false,
            'business_name' => null,
        ]);

    $contact = new ContactData(
        id: 'SF_CONTACT_UPDATE_SOLE_TRADER',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'update@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'John',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
        optedOutOfEmail: false,
        isSoleTrader: true,
        businessName: 'Smith Enterprises',
        website: 'https://smithenterprises.com.au',
    );

    $updated = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($updated)
        ->id->toBe($existing->id)
        ->is_sole_trader->toBeTrue()
        ->business_name->toBe('Smith Enterprises')
        ->website->toBe('https://smithenterprises.com.au');
});

it('creates individual with ABN and GST registration dates', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_DATES',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'dates@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Business',
        middleName: null,
        lastName: 'Owner',
        birthdate: null,
        title: null,
        campaigns: [],
        optedOutOfEmail: false,
        isSoleTrader: true,
        businessName: 'Test Business',
        abnRegistrationDate: Date::parse('2015-06-01'),
        gstRegistrationDate: Date::parse('2015-07-01'),
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual)
        ->abn_registration_date->toDateString()->toBe('2015-06-01')
        ->gst_registration_date->toDateString()->toBe('2015-07-01');
});

it('creates individual with preferred name', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_PREFERRED_NAME',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'preferred@example.test',
        phone: '0412345678',
        mobilePhone: null,
        firstName: 'Jonathan',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
        optedOutOfEmail: false,
        isSoleTrader: false,
        businessName: null,
        preferredName: 'Johnny',
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual)
        ->first_name->toBe('Jonathan')
        ->preferred_name->toBe('Johnny');
});

it('sets introducer metadata fields when IsIntroducer__c is true', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_INTRODUCER',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: null,
        email: 'john@example.test',
        phone: null,
        mobilePhone: '0412345678',
        firstName: 'John',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
        introducer: new IntroducerData(
            agreementType: IntroducerAgreementType::PrivateUnpaid,
            category: IntroducerCategory::Accountant,
            otherCategory: null,
            primaryEmail: 'accounts@introducer.test',
            secondaryEmail: 'accounts2@introducer.test',
            bankAccountName: 'John Smith Trust',
            bankAccountBsb: '062-000',
            bankAccountNumber: '98765432',
        ),
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivateUnpaid)
        ->introducer_category->toBe(IntroducerCategory::Accountant)
        ->introducer_primary_email->toBe('accounts@introducer.test')
        ->introducer_secondary_email->toBe('accounts2@introducer.test')
        ->introducer_bank_account_name->toBe('John Smith Trust')
        ->introducer_bank_account_bsb->toBe('062-000')
        ->introducer_bank_account_number->toBe('98765432');
});

it('does not set introducer metadata when IsIntroducer__c is false', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_NOT_INTRODUCER',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: null,
        email: 'john@example.test',
        phone: null,
        mobilePhone: '0412345678',
        firstName: 'John',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual)
        ->introducer_agreement_type->toBeNull()
        ->introducer_primary_email->toBeNull();
});

it('does not create an introducer user (that is the command\'s responsibility)', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_NO_USER',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: null,
        email: 'john@example.test',
        phone: null,
        mobilePhone: '0412345678',
        firstName: 'John',
        middleName: null,
        lastName: 'Smith',
        birthdate: null,
        title: null,
        campaigns: [],
        introducer: new IntroducerData(
            agreementType: IntroducerAgreementType::PrivatePaid,
            category: null,
            otherCategory: null,
            primaryEmail: null,
            secondaryEmail: null,
            bankAccountName: null,
            bankAccountBsb: null,
            bankAccountNumber: null,
        ),
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual->introducerUsers)->toHaveCount(0);
});

it('creates complete sole trader individual with all new fields', function () {
    $brokerGroup = Group::factory()->nodifiCrm()->create();

    $owner = User::factory()
        ->active()
        ->for($brokerGroup, 'defaultGroup')
        ->hasAttached($brokerGroup)
        ->create();

    $contact = new ContactData(
        id: 'SF_CONTACT_COMPLETE',
        brokerGroupId: (int) $brokerGroup->id,
        brokerGroupName: 'Test Broker Group',
        ownerId: (int) $owner->id,
        mycrmId: 456,
        email: 'complete@example.test',
        phone: '0212345678',
        mobilePhone: '0412345678',
        firstName: 'Sarah',
        middleName: 'Jane',
        lastName: 'Johnson',
        birthdate: Date::parse('1985-03-20'),
        title: 'Ms',
        campaigns: [
            new CampaignData('VIP'),
        ],
        optedOutOfEmail: false,
        isSoleTrader: true,
        businessName: 'Johnson Consulting',
        abnRegistrationDate: Date::parse('2010-01-15'),
        gstRegistrationDate: Date::parse('2010-02-01'),
        preferredName: 'Sally',
        website: 'https://johnsonconsulting.com.au',
    );

    $individual = app(SyncIndividualFromNodifiCrmContact::class)->__invoke($contact);

    expect($individual)
        ->external_id->toBe('SF_CONTACT_COMPLETE')
        ->first_name->toBe('Sarah')
        ->middle_name->toBe('Jane')
        ->last_name->toBe('Johnson')
        ->preferred_name->toBe('Sally')
        ->email->toBe('complete@example.test')
        ->phone->value()->toBe('0412345678')
        ->date_of_birth->toDateString()->toBe('1985-03-20')
        ->marketing_consent->toBeTrue()
        ->is_sole_trader->toBeTrue()
        ->business_name->toBe('Johnson Consulting')
        ->website->toBe('https://johnsonconsulting.com.au')
        ->abn_registration_date->toDateString()->toBe('2010-01-15')
        ->gst_registration_date->toDateString()->toBe('2010-02-01')
        ->marketingTags->toHaveCount(1);
});
