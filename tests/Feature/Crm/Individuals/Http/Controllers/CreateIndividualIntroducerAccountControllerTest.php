<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Notifications\AccountCreatedNotification;
use App\Notifications\ResetPasswordNotification;
use App\User;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    Notification::fake();
    Event::fake();
});

it('activates an inactive user with no password and sends account creation notification', function () {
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

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach($individual);

    $introducerUser->userSetting->update([
        'introducer_email' => 'introducer@example.com',
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNoContent();

    expect($introducerUser->fresh())
        ->active->toBe(1)
        ->email->toBe('introducer@example.com');

    Notification::assertSentTo($introducerUser, AccountCreatedNotification::class);
    Event::assertDispatched(PasswordResetLinkSent::class, fn ($event) => $event->user->id === $introducerUser->id);
});

it('activates an inactive user with password and sends password reset notification', function () {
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

    $introducerUser = User::factory()->create([
        'password' => 'existing-password',
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach($individual);

    $introducerUser->userSetting->update([
        'introducer_email' => 'introducer@example.com',
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNoContent();

    expect($introducerUser->fresh())
        ->active->toBe(1)
        ->email->toBe('introducer@example.com');

    Notification::assertSentTo($introducerUser, ResetPasswordNotification::class);
    Event::assertDispatched(PasswordResetLinkSent::class, fn ($event) => $event->user->id === $introducerUser->id);
});

it('activates a user that is already active', function () {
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

    $introducerUser = User::factory()->create([
        'password' => 'existing-password',
        'active' => true,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach($individual);

    $introducerUser->userSetting->update([
        'introducer_email' => 'introducer@example.com',
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNoContent();

    expect($introducerUser->fresh())
        ->active->toBe(1)
        ->email->toBe('introducer@example.com');

    Notification::assertSentTo($introducerUser, ResetPasswordNotification::class);
    Event::assertDispatched(PasswordResetLinkSent::class, fn ($event) => $event->user->id === $introducerUser->id);
});

it('does not activate user when user is not associated with the individual', function () {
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

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNotFound();

    expect($introducerUser->fresh())
        ->active->toBe(0);

    Notification::assertNothingSent();
    Event::assertNotDispatched(PasswordResetLinkSent::class);
});

it('activates user when user is associated with multiple individuals', function () {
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

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach([$individual1->id, $individual2->id]);

    $introducerUser->userSetting->update([
        'introducer_email' => 'introducer@example.com',
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual1->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNoContent();

    expect($introducerUser->fresh())
        ->active->toBe(1)
        ->email->toBe('introducer@example.com')
        ->individuals->toHaveCount(2);

    Notification::assertSentTo($introducerUser, AccountCreatedNotification::class);
    Event::assertDispatched(PasswordResetLinkSent::class, fn ($event) => $event->user->id === $introducerUser->id);
});

it('denies creating account for asset finance exchange introducers', function () {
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

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $afxGroup->id,
    ]);
    $introducerUser->individuals()->attach($individual);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertForbidden();

    expect($introducerUser->fresh())
        ->active->toBe(0);

    Notification::assertNothingSent();
    Event::assertNotDispatched(PasswordResetLinkSent::class);
});

it('denies creating account for users that have already been provisioned', function () {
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

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach($individual, ['provisioned_at' => now()]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertForbidden();

    expect($introducerUser->fresh())
        ->active->toBe(0);

    Notification::assertNothingSent();
    Event::assertNotDispatched(PasswordResetLinkSent::class);
});

it('marks only the given individual as provisioned when the user is linked to multiple individuals', function () {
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

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach([$individual1->id, $individual2->id]);

    $introducerUser->userSetting->update([
        'introducer_email' => 'introducer@example.com',
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual1->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNoContent();

    $refreshed = $introducerUser->fresh();

    expect($refreshed->individuals()->find($individual1->id))
        ->pivot->provisioned_at->not->toBeNull();

    expect($refreshed->individuals()->find($individual2->id))
        ->pivot->provisioned_at->toBeNull();
});

it('sets the account email address when provisioning', function () {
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

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach($individual);

    $introducerUser->userSetting->update([
        'introducer_email' => 'introducer@example.com',
    ]);

    $originalEmail = $introducerUser->email;

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNoContent();

    expect($introducerUser->fresh())
        ->email->toBe('introducer@example.com')
        ->email->not->toBe($originalEmail)
        ->active->toBe(1);
});

it('rejects provisioning when another user in the same broker scope has the same email', function () {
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

    $existingUser = User::factory()->create([
        'email' => 'duplicate@example.com',
        'default_group_id' => $introducerGroup->id,
    ]);

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach($individual);

    $introducerUser->userSetting->update([
        'introducer_email' => 'duplicate@example.com',
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerUser']);

    expect($introducerUser->fresh())
        ->active->toBe(0);

    expect($introducerUser->individuals()->first())
        ->pivot->provisioned_at->toBeNull();
});

it('allows provisioning when another user is in a different broker scope', function () {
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

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroupA->id,
    ]);
    $introducerUser->individuals()->attach($individual);

    $introducerUser->userSetting->update([
        'introducer_email' => 'shared@example.com',
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNoContent();

    expect($introducerUser->fresh())
        ->active->toBe(1);
});

it('blocks provisioning even when the existing duplicate user is inactive', function () {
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
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach($individual);

    $introducerUser->userSetting->update([
        'introducer_email' => 'duplicate@example.com',
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerUser']);
});

it('fails if there is no email address', function () {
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

    $introducerUser = User::factory()->create([
        'password' => null,
        'active' => false,
        'default_group_id' => $introducerGroup->id,
    ]);
    $introducerUser->individuals()->attach($individual);

    $introducerUser->userSetting->update([
        'introducer_email' => null,
    ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.create-account', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerUser']);

    expect($introducerUser->fresh())
        ->active->toBe(0);
});
