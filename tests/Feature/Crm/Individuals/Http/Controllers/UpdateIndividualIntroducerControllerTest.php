<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

it('updates introducer settings when user setting exists', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    $user->userSetting->update([
        'introducer' => false,
        'introducer_support' => false,
        'introducer_email' => 'old@example.com',
        'introducer_phone' => '0400000000',
    ]);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => true,
                'email' => 'new@example.com',
                'phone' => '0411111111',
            ],
        )
        ->assertNoContent();

    expect($user->userSetting->fresh())
        ->introducer->toBe(1)
        ->introducer_support->toBe(1)
        ->introducer_email->toBe('new@example.com')
        ->introducer_phone->toBe('0411111111');
});

it('fails if user setting does not exist', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);
    $user->userSetting()->delete();

    expect($user->refresh()->userSetting)->toBeNull();

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => false,
                'email' => 'test@example.com',
                'phone' => '0422222222',
            ],
        )
        ->assertNotFound();
});

it('sets introducer to false when provided', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    $user->userSetting->update([
        'introducer' => true,
        'introducer_support' => true,
    ]);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => false,
                'introducerSupport' => false,
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertNoContent();

    expect($user->fresh()->userSetting)
        ->introducer->toBe(0)
        ->introducer_support->toBe(0);
});

it('sets active to true when only one introducer option is true', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->active()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => false,
                'introducerSupport' => false,
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertNoContent();

    expect($user->fresh())
        ->active->toBe(0);

    expect($user->userSetting->fresh())
        ->introducer->toBe(0)
        ->introducer_support->toBe(0);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => false,
                'introducerSupport' => true,
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertNoContent();

    expect($user->fresh())
        ->active->toBe(1);

    expect($user->userSetting->fresh())
        ->introducer->toBe(0)
        ->introducer_support->toBe(1);
});

it('validates introducer is required', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducerSupport' => true,
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducer']);
});

it('validates introducer support is required', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerSupport']);
});

it('allows email to be nullable', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    $user->userSetting->update([
        'introducer_email' => 'test@example.com',
    ]);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => true,
                'email' => null,
                'phone' => '0400000000',
            ],
        )
        ->assertNoContent();

    expect($user->userSetting->fresh())
        ->introducer_email->toBeNull();
});

it('allows phone to be nullable', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    $user->userSetting->update([
        'introducer_phone' => '0400000000',
    ]);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => true,
                'email' => 'test@example.com',
            ],
        )
        ->assertNoContent();

    expect($user->userSetting->fresh())
        ->introducer_phone->toBeNull();
});

it('validates phone is a valid australian phone number', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => true,
                'email' => 'test@example.com',
                'phone' => 'invalid-phone',
            ],
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['phone']);
});

it('validates introducer is a boolean', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => 'not-a-boolean',
                'introducerSupport' => true,
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducer']);
});

it('validates introducer support is a boolean', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => 'not-a-boolean',
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerSupport']);
});

it('returns not found when user is not associated with individual', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $unassociatedUser = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $unassociatedUser->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => true,
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertNotFound();
});

it('updates settings for user associated with multiple individuals', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach([$individual1->id, $individual2->id]);

    $user->userSetting->update([
        'introducer' => false,
        'introducer_support' => false,
    ]);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual1->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => true,
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertNoContent();

    expect($user->fresh()->userSetting)
        ->introducer->toBe(1)
        ->introducer_support->toBe(1);

    expect($user->fresh()->individuals)
        ->toHaveCount(2);
});

it('denies updating settings for asset finance exchange introducers', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $afxGroup = Group::factory()->afx()->create();

    $user = User::factory()->create([
        'default_group_id' => $afxGroup->id,
    ]);
    $user->individuals()->attach($individual);

    $user->userSetting->update([
        'introducer' => false,
        'introducer_support' => false,
        'introducer_email' => 'old@example.com',
        'introducer_phone' => '0400000000',
    ]);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => true,
                'email' => 'new@example.com',
                'phone' => '0411111111',
            ],
        )
        ->assertForbidden();

    expect($user->fresh()->userSetting)
        ->introducer->toBe(0)
        ->introducer_support->toBe(0)
        ->introducer_email->toBe('old@example.com')
        ->introducer_phone->toBe('0400000000');
});

it('validates an incorrect email', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create();

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    actingAs($broker)
        ->patchJson(
            uri: route('api.v2.individuals.introducers.update', [
                'individual' => $individual->id,
                'introducerUser' => $user->id,
            ]),
            data: [
                'introducer' => true,
                'introducerSupport' => true,
                'email' => 'not-a-valid-email',
                'phone' => '0400000000',
            ],
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});
