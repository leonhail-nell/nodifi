<?php

declare(strict_types=1);

use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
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

it('resends password reset notification to the user', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $introducerGroup = Group::factory()->create([
        'crm' => null,
        'platform' => Platform::IntroducerPortal,
        'destination_group_id' => $brokerGroup->id,
    ]);

    PlatformDomain::factory()->introducer()->create([
        'group_id' => $brokerGroup->id,
        'domain' => 'haydn.introducer.test',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerUser = User::factory()
        ->create([
            'password' => 'i-forgot-this',
            'active' => 1,
            'default_group_id' => $introducerGroup->id,
            'platform' => Platform::IntroducerPortal->value,
        ]);
    $introducerUser->individuals()->attach($individual);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.resend-invite', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNoContent();

    Notification::assertSentTo($introducerUser, ResetPasswordNotification::class);
    Event::assertDispatched(PasswordResetLinkSent::class, fn ($event) => $event->user->id === $introducerUser->id);
});

it('resends account creation notification to the user', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $introducerGroup = Group::factory()->create([
        'crm' => null,
        'platform' => Platform::IntroducerPortal,
        'destination_group_id' => $brokerGroup->id,
    ]);

    PlatformDomain::factory()->introducer()->create([
        'group_id' => $brokerGroup->id,
        'domain' => 'haydn.introducer.test',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerUser = User::factory()->create([
        // This user has never been set up.
        'password' => null,
        'active' => 1,
        'default_group_id' => $introducerGroup->id,
        'platform' => Platform::IntroducerPortal->value,
    ]);
    $introducerUser->individuals()->attach($individual);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.resend-invite', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertNoContent();

    Notification::assertSentTo($introducerUser, AccountCreatedNotification::class);
    Event::assertDispatched(PasswordResetLinkSent::class, fn ($event) => $event->user->id === $introducerUser->id);
});

it('fails for an inactive user', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $introducerGroup = Group::factory()->create([
        'crm' => null,
        'platform' => Platform::IntroducerPortal,
        'destination_group_id' => $brokerGroup->id,
    ]);

    PlatformDomain::factory()->introducer()->create([
        'group_id' => $brokerGroup->id,
        'domain' => 'haydn.introducer.test',
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerUser = User::factory()
        ->create([
            'password' => 'i-forgot-this',
            'active' => 0,
            'default_group_id' => $introducerGroup->id,
            'platform' => Platform::IntroducerPortal->value,
        ]);
    $introducerUser->individuals()->attach($individual);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.resend-invite', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerUser']);

    Notification::assertNothingSent();
});

it('returns not found when user is not associated with the individual', function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = User::factory()->create();
    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup)->save();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $unassociatedGroup = Group::factory()->afx()->create();

    $unassociatedUser = User::factory()
        ->grouped($unassociatedGroup)
        ->create([
            'password' => 'i-forgot-this',
            'active' => 1,
            'default_group_id' => $unassociatedGroup->id,
            'platform' => Platform::IntroducerPortal->value,
        ]);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.resend-invite', [
                'individual' => $individual->id,
                'introducerUser' => $unassociatedUser->id,
            ]),
        )
        ->assertNotFound();

    Notification::assertNothingSent();
});

it('denies resending invite for asset finance exchange introducers', function () {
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
        'password' => 'existing-password',
        'active' => 1,
        'default_group_id' => $afxGroup->id,
        'platform' => Platform::IntroducerPortal->value,
    ]);
    $introducerUser->individuals()->attach($individual);

    actingAs($broker)
        ->postJson(
            uri: route('api.v2.individuals.introducers.resend-invite', [
                'individual' => $individual->id,
                'introducerUser' => $introducerUser->id,
            ]),
        )
        ->assertForbidden();

    Notification::assertNothingSent();
    Event::assertNotDispatched(PasswordResetLinkSent::class);
});
