<?php

declare(strict_types=1);

use App\ApplicationForms\Actions\GetAvailableEntityStructureOrganisations;
use App\Enums\ApplicableEntityType;
use App\Enums\Crm;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Support\Collection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
        'group_id' => $this->actor->default_group_id,
    ]);

    $this->action = app(GetAvailableEntityStructureOrganisations::class);
});

it('returns a collection of businesses for non-newcrm groups', function () {
    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Acme Corp',
            'abn_number' => '12345678901',
            'acn_number' => '123456789',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
    );

    expect($result)
        ->toBeInstanceOf(Collection::class)
        ->toHaveCount(1)
        ->and($result->first())
        ->toBeInstanceOf(Business::class)
        ->business_legal_name->toBe('Acme Corp')
        ->abn_number->toBe('12345678901')
        ->acn_number->toBe('123456789');
});

it('excludes businesses without a kind_id', function () {
    Business::factory()
        ->for($this->application)
        ->create(['kind_id' => null]);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Valid Corp']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Valid Corp');
});

it('returns a collection of stdClass rows for newcrm groups when filters are set', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create([
            'legal_name' => 'CRM Organisation Pty Ltd',
            'abn' => '98765432101',
        ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'CRM',
    );

    expect($result)
        ->toBeInstanceOf(Collection::class)
        ->toHaveCount(1)
        ->and($result->first())
        ->toBeInstanceOf(stdClass::class)
        ->entity_type->toBe(ApplicableEntityType::Organisation->value)
        ->name->toBe('CRM Organisation Pty Ltd');
});

it('does not return organisations for non-newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::MyCRM])->save();

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    expect($this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
    ))->toHaveCount(0);
});

it('combines organisations and businesses for newcrm groups when filters are set', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Business']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'Test Organisation']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'test',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Business->value),
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Organisation->value),
        );
});

it('orders by entity type first then by name', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Delta Corp']);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Beta Corp']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'Alpha Corp']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'Charlie Corp']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'corp',
    );

    expect($result)
        ->toHaveCount(4)
        ->sequence(
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Business->value)->name->toBe('Beta Corp'),
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Business->value)->name->toBe('Delta Corp'),
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Organisation->value)->name->toBe('Alpha Corp'),
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Organisation->value)->name->toBe('Charlie Corp'),
        );
});

it('excludes archived organisations', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Active Org',
            'archived_at' => null,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->archived()
        ->create(['legal_name' => 'Archived Org']);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'a',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->name->toBe('Active Org');
});

it('only returns organisations owned by the application group', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $otherGroup = Group::factory()->newcrm()->create();

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['legal_name' => 'Test Owned']);

    Organisation::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create(['legal_name' => 'Test Not Owned']);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'test',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->name->toBe('Test Owned');
});

it('returns business instead of organisation when orphaned business is linked to it', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create([
            'legal_name' => 'Linked Org',
        ]);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Linked Business',
            'organisation_id' => $organisation->id,
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'linked',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->entity_type->toBe(ApplicableEntityType::Business->value)
        ->name->toBe('Linked Business');
});

it('filters businesses by name', function () {
    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Acme Corp']);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Beta Industries']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        name: 'acme',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Acme Corp');
});

it('filters businesses by name case-insensitively', function () {
    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'ACME Corp']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        name: 'acme',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('ACME Corp');
});

it('filters businesses by name using contains matching', function () {
    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Acme Corp']);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Beta Industries']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        name: 'corp',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Acme Corp');
});

it('filters businesses by registered_business_name when business_legal_name is null', function () {
    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => null,
            'registered_business_name' => 'Fallback Corp',
        ]);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Other Business']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        name: 'fallback',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->registered_business_name->toBe('Fallback Corp');
});

it('filters businesses by abn', function () {
    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Match',
            'abn_number' => '12345678901',
        ]);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'No Match',
            'abn_number' => '99999999999',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        abn: '123',
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Match');
});

it('filters businesses by acn', function () {
    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Match',
            'acn_number' => '123456789',
        ]);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'No Match',
            'acn_number' => '999999999',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        acn: '123',
    );

    expect($result)->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Match');
});

it('filters businesses by kindId', function () {
    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Company']);

    Business::factory()
        ->for($this->application)
        ->trust()
        ->create(['business_legal_name' => 'Trust']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        entityType: BusinessKind::company(),
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Company');
});

it('filters organisations and businesses by name for newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Acme Business']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['legal_name' => 'Acme Organisation']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create(['legal_name' => 'Beta Organisation']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'acme',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->name->toStartWith('Acme'),
            fn ($item) => $item->name->toStartWith('Acme'),
        );
});

it('filters organisations and businesses by abn for newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Match Business',
            'abn_number' => '12345678901',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Match Organisation',
            'abn' => '12399999999',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'No Match Organisation',
            'abn' => '99999999999',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        abn: '123',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->name->toBe('Match Business'),
            fn ($item) => $item->name->toBe('Match Organisation'),
        );
});

it('filters organisations and businesses by acn for newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Match Business',
            'acn_number' => '123456789',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'Match Organisation',
            'acn' => '123999999',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create([
            'legal_name' => 'No Match Organisation',
            'acn' => '999999999',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        acn: '123',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->name->toBe('Match Business'),
            fn ($item) => $item->name->toBe('Match Organisation'),
        );
});

it('filters organisations and businesses by kindId for newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Company Business']);

    Business::factory()
        ->for($this->application)
        ->trust()
        ->create(['business_legal_name' => 'Trust Business']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'Company Organisation']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'company',
        entityType: BusinessKind::company(),
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->name->toBe('Company Business'),
            fn ($item) => $item->name->toBe('Company Organisation'),
        );
});

it('excludes root businesses when excludeRootBusinesses is true', function () {
    $rootBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Root Business']);

    AddApplicationPart::make($this->application)
        ->add($rootBusiness)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Orphan Business']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        excludeRootBusinesses: true,
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Orphan Business');
});

it('excludes root businesses for newcrm groups when excludeRootBusinesses is true', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $rootBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Root Business']);

    AddApplicationPart::make($this->application)
        ->add($rootBusiness)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Orphan Business']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'Test Some Organisation']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        excludeRootBusinesses: true,
        name: 'test',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->name->toBe('Test Orphan Business'),
            fn ($item) => $item->name->toBe('Test Some Organisation'),
        );
});

it('excludes businesses that would create a cyclic dependency', function () {
    $parentBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Parent Business']);

    $childBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Child Business']);

    AddApplicationPart::make($this->application)
        ->add($parentBusiness)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $parentPart = AddApplicationPart::make($this->application)
        ->add($childBusiness)
        ->to($parentBusiness)
        ->as(Part::trustee())
        ->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Unrelated Business']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        parentPart: $parentPart,
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Unrelated Business');
});

it('excludes cyclic businesses for newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $parentBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Parent Business']);

    $childBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Child Business']);

    AddApplicationPart::make($this->application)
        ->add($parentBusiness)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $parentPart = AddApplicationPart::make($this->application)
        ->add($childBusiness)
        ->to($parentBusiness)
        ->as(Part::director())
        ->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Unrelated Business']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'Test Some Organisation']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        parentPart: $parentPart,
        name: 'test',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->name->toBe('Test Unrelated Business'),
            fn ($item) => $item->name->toBe('Test Some Organisation'),
        );
});

it('excludes crm organisations linked to cyclic businesses for newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $cyclicOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'Test Cyclic Organisation']);

    $parentBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Test Parent Business',
            'organisation_id' => $cyclicOrganisation->id,
        ]);

    $childBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Child Business']);

    AddApplicationPart::make($this->application)
        ->add($parentBusiness)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    $parentPart = AddApplicationPart::make($this->application)
        ->add($childBusiness)
        ->to($parentBusiness)
        ->as(Part::director())
        ->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Unrelated Business']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'Test Unrelated Organisation']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        parentPart: $parentPart,
        name: 'test',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->name->toBe('Test Unrelated Business'),
            fn ($item) => $item->name->toBe('Test Unrelated Organisation'),
        );
});

it('excludes businesses already attached with the same part-kind', function () {
    $rootBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Root Business']);

    $attachedBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Attached Business']);

    $rootPart = AddApplicationPart::make($this->application)
        ->add($rootBusiness)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($attachedBusiness)
        ->to($rootBusiness)
        ->as(Part::trustee())
        ->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Available Business']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        parentPart: $rootPart,
        partKindId: (string) Part::trustee(),
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Available Business');
});

it('allows the same business under a different part-kind', function () {
    $rootBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Root Business']);

    $attachedBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Attached Business']);

    $rootPart = AddApplicationPart::make($this->application)
        ->add($rootBusiness)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($attachedBusiness)
        ->to($rootBusiness)
        ->as(Part::trustee())
        ->save();

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        parentPart: $rootPart,
        partKindId: (string) Part::director(),
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Attached Business');
});

it('excludes businesses already attached with the same part-kind for newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $rootBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Root Business']);

    $attachedBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Attached Business']);

    $rootPart = AddApplicationPart::make($this->application)
        ->add($rootBusiness)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($attachedBusiness)
        ->to($rootBusiness)
        ->as(Part::trustee())
        ->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Test Available Business']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'Test Some Organisation']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        parentPart: $rootPart,
        partKindId: (string) Part::trustee(),
        name: 'test',
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->name->toBe('Test Available Business'),
            fn ($item) => $item->name->toBe('Test Some Organisation'),
        );
});

it('returns all businesses when no parentPart is provided', function () {
    $parentBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Parent Business']);

    $childBusiness = Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Child Business']);

    AddApplicationPart::make($this->application)
        ->add($parentBusiness)
        ->toLoan()
        ->as(Part::applicant())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($childBusiness)
        ->to($parentBusiness)
        ->as(Part::director())
        ->save();

    expect($this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
    ))->toHaveCount(2);
});

it('limits returned results to 100', function () {
    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->count(120)
        ->create();

    expect($this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
    ))->toHaveCount(100);
});

it('returns only businesses for non-nodifi users on newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Acme Corp',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create([
            'legal_name' => 'CRM Organisation',
        ]);

    $result = $this->action->__invoke(
        application: $this->application,
        brokerGroup: $group->refresh(),
        isNodifiUser: false,
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->toBeInstanceOf(Business::class)
        ->business_legal_name->toBe('Acme Corp');
});

it('returns only businesses when no filters are set for a newcrm user', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'App Business',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create([
            'legal_name' => 'CRM Organisation',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->toBeInstanceOf(Business::class)
        ->business_legal_name->toBe('App Business');
});

it('includes crm_id in the organisation results for a newcrm group', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create([
            'legal_name' => 'Test CRM Org',
        ]);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Test App Business',
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'test',
    );

    expect($result)->toHaveCount(2);

    $businessResult = $result->firstWhere('entity_type', ApplicableEntityType::Business->value);
    $orgResult = $result->firstWhere('entity_type', ApplicableEntityType::Organisation->value);

    expect((string) $orgResult->crm_id)
        ->toBe((string) $organisation->id)
        ->and($businessResult->crm_id)
        ->toBeNull();
});

it('includes CRM organisations when filtering only by entityType', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'App Company']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->company()
        ->create(['legal_name' => 'CRM Company']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        entityType: BusinessKind::company(),
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Business->value)->name->toBe('App Company'),
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Organisation->value)->name->toBe('CRM Company'),
        );
});

it('includes CRM organisations when filtering only by trustType', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->trust()
        ->withTrustType(TrustType::UnitTrust)
        ->create(['business_legal_name' => 'App Unit Trust']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->trust()
        ->create([
            'legal_name' => 'CRM Unit Trust',
            'trust_type' => TrustType::UnitTrust,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->trust()
        ->create([
            'legal_name' => 'CRM Discretionary Trust',
            'trust_type' => TrustType::DiscretionaryTrust,
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        trustType: TrustType::UnitTrust,
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Business->value)->name->toBe('App Unit Trust'),
            fn ($item) => $item->entity_type->toBe(ApplicableEntityType::Organisation->value)->name->toBe('CRM Unit Trust'),
        );
});

it('filters businesses by trust type', function () {
    Business::factory()
        ->for($this->application)
        ->trust()
        ->withTrustType(TrustType::DiscretionaryTrust)
        ->create(['business_legal_name' => 'Discretionary Trust']);

    Business::factory()
        ->for($this->application)
        ->trust()
        ->withTrustType(TrustType::UnitTrust)
        ->create(['business_legal_name' => 'Unit Trust']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        entityType: BusinessKind::trust(),
        trustType: TrustType::DiscretionaryTrust,
    );

    expect($result)
        ->toHaveCount(1)
        ->and($result->first())
        ->business_legal_name->toBe('Discretionary Trust');
});

it('returns all trusts when trust type filter is null', function () {
    Business::factory()
        ->for($this->application)
        ->trust()
        ->withTrustType(TrustType::DiscretionaryTrust)
        ->create(['business_legal_name' => 'Discretionary Trust']);

    Business::factory()
        ->for($this->application)
        ->trust()
        ->withTrustType(TrustType::UnitTrust)
        ->create(['business_legal_name' => 'Unit Trust']);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $this->actor->defaultGroup,
        entityType: BusinessKind::trust(),
    );

    expect($result)->toHaveCount(2);
});

it('filters organisations and businesses by trust type for newcrm groups', function () {
    $group = $this->actor->defaultGroup;
    $group->forceFill(['crm' => Crm::NewCRM])->save();

    Business::factory()
        ->for($this->application)
        ->trust()
        ->withTrustType(TrustType::UnitTrust)
        ->create(['business_legal_name' => 'Test Unit Trust Business']);

    Business::factory()
        ->for($this->application)
        ->trust()
        ->withTrustType(TrustType::DiscretionaryTrust)
        ->create(['business_legal_name' => 'Test Discretionary Trust Business']);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->trust()
        ->create([
            'legal_name' => 'Test Unit Trust Organisation',
            'trust_type' => TrustType::UnitTrust,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->trust()
        ->create([
            'legal_name' => 'Test Discretionary Trust Organisation',
            'trust_type' => TrustType::DiscretionaryTrust,
        ]);

    $result = $this->action->__invoke(
        application: $this->application->refresh(),
        brokerGroup: $group->refresh(),
        isNodifiUser: true,
        name: 'test',
        entityType: BusinessKind::trust(),
        trustType: TrustType::UnitTrust,
    );

    expect($result)
        ->toHaveCount(2)
        ->sequence(
            fn ($item) => $item->name->toBe('Test Unit Trust Business'),
            fn ($item) => $item->name->toBe('Test Unit Trust Organisation'),
        );
});
