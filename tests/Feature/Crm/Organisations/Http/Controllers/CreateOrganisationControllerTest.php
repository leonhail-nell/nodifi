<?php

declare(strict_types=1);

use App\Crm\Jobs\CreateBoxFolderForCrmEntity;
use App\Crm\Organisations\Actions\CheckForDuplicates;
use App\Enums\TrustType;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('creates an organisation successfully', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(collect());

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::company()->value,
        'abn' => '12345678901',
        'acn' => '123456789',
        'legalName' => 'Test Company Pty Ltd',
        'businessName' => 'Test Company',
    ])->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json->has('id')->etc());

    expect(Organisation::query()->count())->toBe(1);

    expect(Organisation::first())
        ->owning_user_id->toBe($user->id)
        ->kind_id->toBe(Kinds\Business::company()->value)
        ->abn->toBe('12345678901')
        ->acn->toBe('123456789')
        ->legal_name->toBe('Test Company Pty Ltd')
        ->business_name->toBe('Test Company')
        ->trust_type->toBeNull();
});

it('creates a trust organisation with trust type', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(collect());

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::trust()->value,
        'trustType' => TrustType::UnitTrust->value,
        'abn' => '98765432101',
        'legalName' => 'Test Trust',
        'businessName' => 'Test Trust Trading',
    ])->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json->has('id')->etc());

    expect(Organisation::first())
        ->kind_id->toBe(Kinds\Business::trust()->value)
        ->trust_type->toBe(TrustType::UnitTrust)
        ->abn->toBe('98765432101')
        ->legal_name->toBe('Test Trust')
        ->business_name->toBe('Test Trust Trading');
});

it('creates organisation with minimal required data', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(collect());

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::partnership()->value,
        'legalName' => 'Minimal Partnership',
    ])->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json->has('id')->etc());

    expect(Organisation::first())
        ->kind_id->toBe(Kinds\Business::partnership()->value)
        ->abn->toBeNull()
        ->acn->toBeNull()
        ->legal_name->toBe('Minimal Partnership')
        ->business_name->toBeNull()
        ->trust_type->toBeNull();
});

it('validates required fields', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['entityType']);
});

it('validates trust type is required for trust entity type', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::trust()->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['trustType']);
});

it('validates ABN format', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::company()->value,
        'abn' => '123456789', // Too short
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['abn']);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::company()->value,
        'abn' => '123456789012', // Too long
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['abn']);
});

it('validates ACN format', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::company()->value,
        'acn' => '12345678', // Too short
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['acn']);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::company()->value,
        'acn' => '1234567890', // Too long
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['acn']);
});

it('requires duplicate check acknowledgment when duplicates exist', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    // Mock that duplicates exist
    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(collect([Organisation::factory()->make()]));

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'Duplicate Company',
        'abn' => '11111111111',
        'acn' => '111111111',
        'businessName' => 'Duplicate Business',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['duplicatesChecked']);
});

it('allows creation when duplicate check is acknowledged', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    // Mock that duplicates exist
    CheckForDuplicates::shouldBeInvoked()
        ->once()
        ->withArgs([$user->defaultGroup, null, null, 'Duplicate Company', null])
        ->andReturn(collect([Organisation::factory()->make()]))
        ->shouldReceive('__invoke')
        ->once()
        ->withArgs([$user->defaultGroup, null, null])
        ->andReturn(collect());

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'Duplicate Company',
        'duplicatesChecked' => true,
    ])->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json->has('id')->etc());

    expect(Organisation::query()->count())->toBe(1);
});

it('fails creation when duplicate check is triggered for abn and acn', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    // Mock that duplicates exist
    CheckForDuplicates::shouldBeInvoked()
        ->once()
        ->withArgs([$user->defaultGroup, '11111111111', '111111111', 'Some Name', null])
        ->andReturn(collect([Organisation::factory()->make()]))
        ->shouldReceive('__invoke')
        ->once()
        ->withArgs([$user->defaultGroup, '11111111111', '111111111'])
        ->andReturn(collect([Organisation::factory()->make()]));

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::company()->value,
        'legalName' => 'Some Name',
        'abn' => '11111111111',
        'acn' => '111111111',
        'duplicatesChecked' => true,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['duplicatesChecked']);
});

it('validates entity type enum', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => 'invalid-type',
        'legalName' => 'Some Name',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['entityType']);
});

it('validates trust type enum', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    actingAs($user);

    postJson(route('api.v2.organisations.store'), [
        'entityType' => Kinds\Business::trust()->value,
        'legalName' => 'Some Name',
        'trustType' => 'invalid-trust-type',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['trustType']);
});

it('dispatches the job to create the box folder', function () {
    $user = User::factory()
        ->active()
        ->newcrm()
        ->create();

    actingAs($user);

    postJson(
        uri: route('api.v2.organisations.store'),
        data: [
            'entityType' => Kinds\Business::partnership()->value,
            'legalName' => 'Test Box Folder Creation',
        ]
    )->assertCreated()
        ->assertJson(fn (AssertableJson $json) => $json->has('id')->etc());

    Queue::assertPushed(CreateBoxFolderForCrmEntity::class);
});
