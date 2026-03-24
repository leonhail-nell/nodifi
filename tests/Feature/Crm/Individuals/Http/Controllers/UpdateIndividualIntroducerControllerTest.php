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
        ->introducer_phone->value()->toBe('0411111111');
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

it('does not reenable the user account when re-adding introducer roles', function () {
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

    $user = User::factory()->inactive()->create([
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
                'introducerSupport' => true,
                'email' => 'test@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertNoContent();

    expect($user->fresh())
        ->active->toBe(0);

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
        ->introducer_phone->value()->toBe('0400000000');
});

it('rejects update when another user in the same broker scope has the same email', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create([
        'destination_group_id' => $brokerGroup->id,
    ]);

    User::factory()->create([
        'email' => 'duplicate@example.com',
        'default_group_id' => $introducerGroup->id,
    ]);

    $user = User::factory()->create([
        'default_group_id' => $introducerGroup->id,
    ]);
    $user->individuals()->attach($individual);

    $user->userSetting->update([
        'introducer_email' => 'old@example.com',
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
                'email' => 'duplicate@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    expect($user->userSetting->fresh())
        ->introducer_email->toBe('old@example.com');
});

it('allows update when email matches a user in a different broker scope', function () {
    $brokerGroupA = Group::factory()
        ->newcrm()
        ->create();

    $brokerGroupB = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroupA);
    $broker->defaultGroup()->associate($brokerGroupA)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroupA)
        ->create();

    $introducerGroupA = Group::factory()->newcrm()->create([
        'destination_group_id' => $brokerGroupA->id,
    ]);

    $introducerGroupB = Group::factory()->newcrm()->create([
        'destination_group_id' => $brokerGroupB->id,
    ]);

    User::factory()->create([
        'email' => 'shared@example.com',
        'default_group_id' => $introducerGroupB->id,
    ]);

    $user = User::factory()->create([
        'default_group_id' => $introducerGroupA->id,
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
                'email' => 'shared@example.com',
                'phone' => '0400000000',
            ],
        )
        ->assertNoContent();

    expect($user->userSetting->fresh())
        ->introducer_email->toBe('shared@example.com');
});

it('allows update when email is null', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerGroup = Group::factory()->newcrm()->create([
        'destination_group_id' => $brokerGroup->id,
    ]);

    User::factory()->create([
        'email' => 'existing@example.com',
        'default_group_id' => $introducerGroup->id,
    ]);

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
                'email' => null,
                'phone' => '0400000000',
            ],
        )
        ->assertNoContent();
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
