<?php

declare(strict_types=1);

use App\Enums\ApplicableEntityType;
use App\Enums\Crm;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
        'group_id' => $this->actor->default_group_id,
    ]);
});

it('rejects request without application access', function () {
    $unauthenticated = User::factory()->active()->create();

    actingAs($unauthenticated);

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
        ]),
    )->assertForbidden();
});

it('returns the expected business json structure', function () {
    actingAs($this->actor);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Acme Corp',
            'abn_number' => '12345678901',
            'acn_number' => '123456789',
        ]);

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->type->toBe(ApplicableEntityType::Business->value)
            ->{0}->title->toBe('Acme Corp')
            ->{0}->subtitles->toContain('ABN 12345678901')
            ->{0}->subtitles->toContain('ACN 123456789')
        );
});

it('returns the expected ordered union json structure', function () {
    actingAs($this->actor);

    $this->actor->defaultGroupOrFail()
        ->forceFill([
            'crm' => Crm::NewCRM,
        ])->save();

    Organisation::factory()
        ->ownedByBrokerGroup($this->actor->refresh()->defaultGroupOrFail())
        ->company()
        ->create([
            'legal_name' => 'Test ZZZ Organisation',
            'abn' => '98765432109',
            'acn' => '987654321',
        ]);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Test Acme Corp',
            'abn_number' => '12345678901',
            'acn_number' => '123456789',
        ]);

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
            'entityName' => 'Test',
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(2)
            ->{0}->type->toBe(ApplicableEntityType::Business->value)
            ->{0}->title->toBe('Test Acme Corp')
            ->{0}->subtitles->toContain('ABN 12345678901')
            ->{0}->subtitles->toContain('ACN 123456789')
            ->{1}->type->toBe(ApplicableEntityType::Organisation->value)
            ->{1}->title->toBe('Test ZZZ Organisation')
            ->{1}->subtitles->toContain('ABN 98765432109')
            ->{1}->subtitles->toContain('ACN 987654321')
        );
});

it('accepts multiple filter query parameters', function () {
    actingAs($this->actor);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Beta Corp',
            'abn_number' => '12345678901',
            'acn_number' => '123456789',
        ]);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Beta Industries',
            'abn_number' => '12345678902',
            'acn_number' => '123456780',
        ]);

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
            'entityName' => 'Beta',
            'abn' => '123',
            'acn' => '1234',
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(2)
            ->{0}->title->toBe('Beta Corp')
            ->{1}->title->toBe('Beta Industries')
        );
});

it('accepts multiple filter query parameters across multiple entity types', function () {
    actingAs($this->actor);

    $this->actor->defaultGroupOrFail()
        ->forceFill([
            'crm' => Crm::NewCRM,
        ])->save();

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Beta Corp',
            'abn_number' => '12345678901',
            'acn_number' => '123456789',
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->actor->refresh()->defaultGroupOrFail())
        ->company()
        ->create([
            'legal_name' => 'Beta Industries',
            'abn' => '12345678902',
            'acn' => '123456780',
        ]);

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
            'entityName' => 'Beta',
            'abn' => '123',
            'acn' => '1234',
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(2)
            ->{0}->type->toBe(ApplicableEntityType::Business->value)
            ->{0}->title->toBe('Beta Corp')
            ->{1}->type->toBe(ApplicableEntityType::Organisation->value)
            ->{1}->title->toBe('Beta Industries')
        );
});

it('filters by entityType', function () {
    actingAs($this->actor);

    Business::factory()
        ->for($this->application)
        ->commercialCompany()
        ->create(['business_legal_name' => 'Company Business']);

    Business::factory()
        ->for($this->application)
        ->trust()
        ->create(['business_legal_name' => 'Trust Business']);

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
            'entityType' => (string) BusinessKind::company(),
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->title->toBe('Company Business')
        );
});

it('excludes cyclic businesses when parentPartId is provided', function () {
    actingAs($this->actor);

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

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
            'parentPartId' => $parentPart->id,
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->title->toBe('Unrelated Business')
        );
});

it('excludes businesses already attached with the same partKindId', function () {
    actingAs($this->actor);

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

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
            'parentPartId' => $rootPart->id,
            'partKindId' => (string) Part::trustee(),
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->title->toBe('Available Business')
        );
});

it('filters by trustType', function () {
    actingAs($this->actor);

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

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
            'entityType' => (string) BusinessKind::trust(),
            'trustType' => TrustType::DiscretionaryTrust->value,
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->title->toBe('Discretionary Trust')
        );
});

it('filters by trustType across businesses and organisations for newcrm groups', function () {
    actingAs($this->actor);

    $this->actor->defaultGroupOrFail()
        ->forceFill(['crm' => Crm::NewCRM])
        ->save();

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
        ->ownedByBrokerGroup($this->actor->refresh()->defaultGroupOrFail())
        ->trust()
        ->create([
            'legal_name' => 'Test Unit Trust Organisation',
            'trust_type' => TrustType::UnitTrust,
        ]);

    Organisation::factory()
        ->ownedByBrokerGroup($this->actor->defaultGroupOrFail())
        ->trust()
        ->create([
            'legal_name' => 'Test Discretionary Trust Organisation',
            'trust_type' => TrustType::DiscretionaryTrust,
        ]);

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
            'entityName' => 'Test',
            'entityType' => (string) BusinessKind::trust(),
            'trustType' => TrustType::UnitTrust->value,
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(2)
            ->{0}->title->toBe('Test Unit Trust Business')
            ->{1}->title->toBe('Test Unit Trust Organisation')
        );
});

it('allows the same business under a different partKindId', function () {
    actingAs($this->actor);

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

    getJson(
        route('api.v2.applications.available-organisations', [
            'application' => $this->application->guid,
            'parentPartId' => $rootPart->id,
            'partKindId' => (string) Part::director(),
        ]),
    )
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->toHaveCount(1)
            ->{0}->title->toBe('Attached Business')
        );
});
